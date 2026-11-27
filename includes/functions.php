<?php
require_once __DIR__ . '/../config/database.php';
function e(mixed $x): string { return htmlspecialchars((string)$x, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $route=''): string { return BASE_URL . '/' . ltrim($route,'/'); }
function go(string $route): never { header('Location: '.url($route)); exit; }
function token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(token()).'">'; }
function check_csrf(): void { if (!hash_equals(token(), (string)($_POST['csrf']??''))) { http_response_code(403); exit('Invalid security token. Refresh and try again.'); } }
function post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }
function notice(string $msg, string $type='success'): void { $_SESSION['flash'] = [$msg,$type]; }
function show_notice(): void { if (!isset($_SESSION['flash'])) return; [$msg,$type]=$_SESSION['flash'];unset($_SESSION['flash']); echo '<div class="alert '.($type==='error'?'error':'success').'">'.e($msg).'</div>'; }
function customer_id(): int { return (int)($_SESSION['user_id']??0); }
function current_user(): ?array { if (!customer_id())return null; $q=db()->prepare('SELECT id,username,full_name,email,role,points,status FROM users WHERE id=?');$q->execute([customer_id()]);return $q->fetch()?:null; }
function require_login(string $role=''): array { $u=current_user(); if (!$u || $u['status']!=='active') go('login.php');if ($role!=='' && $u['role']!==$role){http_response_code(403);exit('Access denied');}return $u; }
function scalar(string $sql, array $params=[]): int { $q=db()->prepare($sql);$q->execute($params);return (int)$q->fetchColumn(); }
function valid_code(string $code): bool { return (bool)preg_match('/^[A-Z0-9-]{8,40}$/D',$code); }
function logged_attempt(int $uid, string $code, string $result): void { $q=db()->prepare('INSERT INTO code_attempt_logs(user_id,code_entered,result,ip_address) VALUES (?,?,?,?)');$q->execute([$uid,substr($code,0,80),$result,substr((string)($_SERVER['REMOTE_ADDR']??''),0,45)]); }
function rate_limited(int $uid): bool { return scalar('SELECT COUNT(*) FROM code_attempt_logs WHERE user_id=? AND result IN (\'invalid\',\'used\',\'inactive\') AND created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)',[$uid])>=10; }
function earn_points(int $uid, string $raw): array {
 $code=strtoupper(trim($raw));
 if(rate_limited($uid))return [false,'Too many unsuccessful claims. Try again in 15 minutes.'];
 if(!valid_code($code)){logged_attempt($uid,$code,'invalid');return [false,'Invalid code format.'];}
 $pdo=db();
 try {
  $pdo->beginTransaction();
  $q=$pdo->prepare('SELECT c.id,c.status,p.points,p.status AS product_status FROM product_codes c JOIN products p ON p.id=c.product_id WHERE c.code_hash=? FOR UPDATE');
  $q->execute([hash('sha256',$code)]);$c=$q->fetch();
  if(!$c){$pdo->commit();logged_attempt($uid,$code,'invalid');return [false,'Code not found.'];}
  if($c['status']!=='unused'){$pdo->commit();logged_attempt($uid,$code,'used');return [false,'This code has already been claimed.'];}
  if($c['product_status']!=='active'){$pdo->commit();logged_attempt($uid,$code,'inactive');return [false,'This product is inactive.'];}
  $q=$pdo->prepare("UPDATE product_codes SET status='used',claimed_by=?,claimed_at=NOW() WHERE id=? AND status='unused'");$q->execute([$uid,$c['id']]);
  if($q->rowCount()!==1)throw new RuntimeException('Concurrent claim rejected');
  $q=$pdo->prepare('UPDATE users SET points=points+? WHERE id=? AND status=\'active\'');$q->execute([(int)$c['points'],$uid]);
  if($q->rowCount()!==1)throw new RuntimeException('Account unavailable');
  $q=$pdo->prepare("INSERT INTO reward_transactions(user_id,points_change,type,reference_id,description) VALUES (? ,?,'earn',?,'Product code claimed')");$q->execute([$uid,(int)$c['points'],$c['id']]);
  $pdo->commit();logged_attempt($uid,$code,'success');return [true,'Success! '.(int)$c['points'].' points added.'];
 }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();error_log($ex->getMessage());return [false,'Could not process the claim. Please try again.'];}
}
function make_code(): string { return 'BOX-'.strtoupper(bin2hex(random_bytes(8))); }
