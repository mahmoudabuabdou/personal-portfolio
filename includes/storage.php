<?php
// One repository API for local development and MySQL production.
final class PortfolioStore {
    private $pdo = null;
    private $path = null;
    public $mode;
    public function __construct(array $config) {
        $this->mode = $config['driver'] ?? 'mysql';
        if ($this->mode === 'file') {
            if (PHP_SAPI !== 'cli' && (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true) || !preg_match('~^(localhost|127\.0\.0\.1|\[::1\])(?::[0-9]+)?$~iD',$_SERVER['HTTP_HOST']??''))) throw new RuntimeException('Local mode disabled remotely');
            $this->path = __DIR__.'/../database/local-state.php';
            return;
        }
        if ($this->mode !== 'mysql') throw new RuntimeException('Invalid storage driver');
        $this->pdo = new PDO('mysql:host='.$config['host'].';dbname='.$config['name'].';charset=utf8mb4', $config['user'], $config['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
        $this->pdo->query('SELECT content_key FROM pf_content LIMIT 1');
    }
    private function file(callable $callback, bool $write=false) {
        $fh = fopen($this->path, 'c+b');
        if (!$fh) throw new RuntimeException('Cannot open local storage');
        try {
            if (!flock($fh, $write ? LOCK_EX : LOCK_SH)) throw new RuntimeException('Storage lock failed');
            $raw = stream_get_contents($fh);
            $prefix = "<?php http_response_code(404); exit; __halt_compiler(); ?>\n";
            $state = $raw === '' ? ['content'=>[], 'admin'=>null, 'messages'=>[], 'next'=>1, 'visits'=>[]] : json_decode(substr($raw, strlen($prefix)), true, 512, JSON_THROW_ON_ERROR);
            $result = $callback($state);
            if ($write) {
                $bytes = $prefix.json_encode($state, JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
                rewind($fh); if (!ftruncate($fh, 0) || fwrite($fh,$bytes) !== strlen($bytes) || !fflush($fh)) throw new RuntimeException('Storage write failed');
            }
            return $result;
        } finally { flock($fh,LOCK_UN); fclose($fh); }
    }
    public function content(): array {
        if (!$this->pdo) return $this->file(fn($s)=>$s['content']);
        $out=[]; foreach ($this->pdo->query('SELECT content_key, content_json FROM pf_content') as $r) $out[$r['content_key']]=json_decode($r['content_json'],true,512,JSON_THROW_ON_ERROR); return $out;
    }
    public function save(string $key, $value): void {
        if (!$this->pdo) { $this->file(function(&$s)use($key,$value){$s['content'][$key]=$value;},true); return; }
        $q=$this->pdo->prepare('INSERT INTO pf_content (content_key,content_json) VALUES (?,?) ON DUPLICATE KEY UPDATE content_json=VALUES(content_json)'); $q->execute([$key,json_encode($value,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
    }
    public function admin(): ?array {
        if (!$this->pdo) return $this->file(fn($s)=>$s['admin']);
        return $this->pdo->query('SELECT id, username, password_hash FROM pf_admin WHERE id=1')->fetch() ?: null;
    }
    public function createAdmin(string $username,string $hash): bool {
        if (!$this->pdo) return $this->file(function(&$s)use($username,$hash){if($s['admin'])return false; $s['admin']=['id'=>1,'username'=>$username,'password_hash'=>$hash];return true;},true);
        try { $this->pdo->prepare('INSERT INTO pf_admin (id,username,password_hash) VALUES (1,?,?)')->execute([$username,$hash]); return true; } catch(PDOException $e){ if($e->getCode()==='23000')return false; throw $e; }
    }
    public function updateAdmin(string $username,string $hash): void {
        if (!$this->pdo) {$this->file(function(&$s)use($username,$hash){$s['admin']=['id'=>1,'username'=>$username,'password_hash'=>$hash];},true);return;}
        $this->pdo->prepare('UPDATE pf_admin SET username=?,password_hash=? WHERE id=1')->execute([$username,$hash]);
    }
    public function message(array $m): void {
        if (!$this->pdo) {$this->file(function(&$s)use($m){$id=$s['next']++;$s['messages'][$id]=$m+['id'=>$id,'is_read'=>0,'created_at'=>gmdate('Y-m-d H:i:s')];},true);return;}
        $this->pdo->prepare('INSERT INTO pf_messages (name,email,subject,message) VALUES (?,?,?,?)')->execute([$m['name'],$m['email'],$m['subject'],$m['message']]);
    }
    public function messages(int $page=1): array {
        $offset=max(0,$page-1)*25;
        if (!$this->pdo) return $this->file(fn($s)=>array_slice(array_reverse(array_values($s['messages'])), $offset,25));
        $q=$this->pdo->prepare('SELECT * FROM pf_messages ORDER BY id DESC LIMIT 25 OFFSET ?');$q->bindValue(1,$offset,PDO::PARAM_INT);$q->execute();return $q->fetchAll();
    }
    public function messageCount(bool $unread=false): int {
        if (!$this->pdo) return $this->file(fn($s)=>count($unread?array_filter($s['messages'],fn($m)=>!$m['is_read']):$s['messages']));
        return (int)$this->pdo->query('SELECT COUNT(*) FROM pf_messages'.($unread?' WHERE is_read=0':''))->fetchColumn();
    }
    public function messageAction(int $id,string $action):void {
        if (!$this->pdo) {$this->file(function(&$s)use($id,$action){if(!isset($s['messages'][$id]))return;if($action==='delete')unset($s['messages'][$id]);else $s['messages'][$id]['is_read']=$action==='read'?1:0;},true);return;}
        if($action==='delete')$this->pdo->prepare('DELETE FROM pf_messages WHERE id=?')->execute([$id]);else $this->pdo->prepare('UPDATE pf_messages SET is_read=? WHERE id=?')->execute([$action==='read'?1:0,$id]);
    }
    public function visit(string $day,bool $new):void {
        if (!$this->pdo) {$this->file(function(&$s)use($day,$new){$s['visits'][$day]=$s['visits'][$day]??['day'=>$day,'pageviews'=>0,'sessions'=>0];$s['visits'][$day]['pageviews']++;$s['visits'][$day]['sessions']+=(int)$new;},true);return;}
        $this->pdo->prepare('INSERT INTO pf_visits (day,pageviews,sessions) VALUES (?,1,?) ON DUPLICATE KEY UPDATE pageviews=pageviews+1,sessions=sessions+VALUES(sessions)')->execute([$day,(int)$new]);
    }
    public function allow(string $scope,int $max,int $seconds):bool {
        // Fixed-window limits keyed by a digest rather than a raw IP address.
        $window=intdiv(time(),$seconds)*$seconds;
        $key=hash('sha256',$scope.'|'.($_SERVER['REMOTE_ADDR']??'local').'|'.$window);
        if (!$this->pdo) return $this->file(function(&$s)use($key,$window,$seconds,$max){$s['limits']=$s['limits']??[];foreach($s['limits'] as $k=>$v)if($v['expires']<time())unset($s['limits'][$k]);$s['limits'][$key]=$s['limits'][$key]??['count'=>0,'expires'=>$window+$seconds];$s['limits'][$key]['count']++;return $s['limits'][$key]['count']<=$max;},true);
        $this->pdo->prepare('DELETE FROM pf_rate WHERE expires < ?')->execute([time()]);
        $this->pdo->prepare('INSERT INTO pf_rate (rate_key,hits,expires) VALUES (?,1,?) ON DUPLICATE KEY UPDATE hits=hits+1')->execute([$key,$window+$seconds]);
        $q=$this->pdo->prepare('SELECT hits FROM pf_rate WHERE rate_key=?');$q->execute([$key]);return (int)$q->fetchColumn()<=$max;
    }
    public function visits(int $days=30):array {
        $since=gmdate('Y-m-d',time()-($days-1)*86400);
        if (!$this->pdo) return $this->file(function($s)use($since){$rows=array_filter($s['visits'],fn($r)=>$r['day'] >= $since);ksort($rows);return array_values($rows);});
        $q=$this->pdo->prepare('SELECT * FROM pf_visits WHERE day>=? ORDER BY day');$q->execute([$since]);return $q->fetchAll();
    }
}
function store(): ?PortfolioStore {
    static $loaded=false,$store=null;
    if(!$loaded){$loaded=true;try{$store=new PortfolioStore(require __DIR__.'/../database/config.php');}catch(Throwable $e){error_log('Portfolio storage unavailable: '.get_class($e));}}
    return $store;
}
