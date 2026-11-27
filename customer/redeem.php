<?php
require_once __DIR__.'/../includes/functions.php';$u=require_login('customer');if(!post()){go('customer/rewards.php');}check_csrf();$rid=(int)($_POST['reward_id']??0);$pdo=db();
try{$pdo->beginTransaction();$q=$pdo->prepare("SELECT * FROM rewards WHERE id=? AND status='active' FOR UPDATE");$q->execute([$rid]);$r=$q->fetch();if(!$r||(int)$r['stock']<1)throw new DomainException('Reward unavailable.');
$q=$pdo->prepare('UPDATE users SET points=points-? WHERE id=? AND points>=? AND status=\'active\'');$q->execute([(int)$r['points_cost'],$u['id'],(int)$r['points_cost']]);if($q->rowCount()!==1)throw new DomainException('Not enough reward points.');
$q=$pdo->prepare('UPDATE rewards SET stock=stock-1 WHERE id=? AND stock>0');$q->execute([$rid]);if($q->rowCount()!==1)throw new DomainException('Out of stock.');
$q=$pdo->prepare("INSERT INTO reward_redemptions(user_id,reward_id,points_spent,status) VALUES (?,?,?,'pending')");$q->execute([$u['id'],$rid,$r['points_cost']]);$redemption=(int)$pdo->lastInsertId();
$q=$pdo->prepare("INSERT INTO reward_transactions(user_id,points_change,type,reference_id,description) VALUES (?,?,'redeem',?,'Reward requested')");$q->execute([$u['id'],-(int)$r['points_cost'],$redemption]);$pdo->commit();notice('Reward request submitted for admin approval.');}
catch(DomainException $ex){if($pdo->inTransaction())$pdo->rollBack();notice($ex->getMessage(),'error');}
catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();error_log($ex->getMessage());notice('Could not redeem. Try again.','error');}go('customer/rewards.php');
