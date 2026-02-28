<?php

function sessionUpdate($mcid, $pdo) {
    // セッションがまだ開始されていなければ開始する
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // ※ @session_destroy(); はログイン状態が消えるため削除しました！
    
    $session = session_id();

    // データベースのセッション情報を更新
    $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':session', $session);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    return $session;
}

function neverSelect($mcid, $pdo) {
    $sql = "SELECT never FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute(); 

    $row = $all->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['never'] : 0;
}

function caratSelect($mcid, $pdo) {
    $sql = "SELECT carat FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute(); 

    $row = $all->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['carat'] : 0;
}

function fptSelect($mcid, $pdo) {
    $sql = "SELECT fpt FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute(); 

    $row = $all->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['fpt'] : 0;
}

function neverUpdate($mcid, $value, $ts, $ip, $division, $info, $session, $pdo) {
    // 取得してから計算するのではなく、直接データベース側で加算・減算させる（連打によるバグ防止）
    $sql = "UPDATE t_user SET never = never + :value WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':value', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    // 履歴の保存（SQLインジェクション対策の prepare を使用）
    $sql_hist = "INSERT INTO t_history (mcid, value, ts, ip, division, info, session) VALUES (:mcid, :value, :ts, :ip, :division, :info, :session)";
    $stmt = $pdo->prepare($sql_hist);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->bindValue(':value', $value);
    $stmt->bindValue(':ts', $ts);
    $stmt->bindValue(':ip', $ip);
    $stmt->bindValue(':division', $division);
    $stmt->bindValue(':info', $info);
    $stmt->bindValue(':session', $session);
    $stmt->execute();
}

function caratUpdate($mcid, $value, $pdo) {
    $sql = "UPDATE t_user SET carat = carat + :value WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':value', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function fptUpdate($mcid, $value, $ts, $ip, $info, $session, $pdo) {
    $sql = "UPDATE t_user SET fpt = fpt + :value WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':value', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $sql_hist = "INSERT INTO t_history (mcid, value, ts, ip, division, info, session) VALUES (:mcid, :value, :ts, :ip, 'fpt', :info, :session)";
    $stmt = $pdo->prepare($sql_hist);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->bindValue(':value', $value);
    $stmt->bindValue(':ts', $ts);
    $stmt->bindValue(':ip', $ip);
    $stmt->bindValue(':info', $info);
    $stmt->bindValue(':session', $session);
    $stmt->execute();
}

function VIPptUpdate($mcid, $value, $ts, $ip, $info, $session, $pdo) {
    $sql = "UPDATE t_user SET vippt = vippt + :value WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':value', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $sql_hist = "INSERT INTO t_history (mcid, value, ts, ip, division, info, session) VALUES (:mcid, :value, :ts, :ip, 'VIPpt', :info, :session)";
    $stmt = $pdo->prepare($sql_hist);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->bindValue(':value', $value);
    $stmt->bindValue(':ts', $ts);
    $stmt->bindValue(':ip', $ip);
    $stmt->bindValue(':info', $info);
    $stmt->bindValue(':session', $session);
    $stmt->execute();
}

function getSetting($name, $pdo) {
    $sql = "SELECT setting FROM t_setting WHERE name = :name";
    $all = $pdo->prepare($sql);
    $all->bindValue(':name', $name);
    $all->execute(); 
    
    $row = $all->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['setting'] : null;
}

function trophyUpdate($mcid, $trophy, $condition, $value, $pdo) {
    // 以前の query() だとバグの元になるため prepare() に修正
    $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
    
    $row = $all->fetch(PDO::FETCH_ASSOC);
    $trophy_situation = $row ? $row[$trophy] : '';

    if ($trophy_situation == $condition) {
        $sql_update = "UPDATE t_trophy SET $trophy = :value WHERE mcid = :mcid";
        $update = $pdo->prepare($sql_update);
        $update->bindValue(':value', $value);
        $update->bindValue(':mcid', $mcid);
        $update->execute();

        return $trophy . " : " . $trophy_situation . " -> " . $value;
    } else {
        return "Error";
    }
}

function permissionCheck($mcid, $permission, $pdo) {
    $sql = "SELECT * FROM t_permission WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
    
    $row = $all->fetch(PDO::FETCH_ASSOC);
    return $row ? $row[$permission] : '';
}

?>