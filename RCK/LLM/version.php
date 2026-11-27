<?php
header("Content-Type: text/plain; charset=UTF-8");
require_once(__DIR__."/../../env.php");

$stmt = $sql->prepare("SELECT `ID`, `VERSION`, `CREATE_AT`, LENGTH(`TEXT`) AS `SIZE` FROM `RCK_VERSION` WHERE `ARTICLE` = :article ORDER BY `CREATE_AT` DESC LIMIT 1;");
$stmt->bindValue(":article", $_GET["RCK"], PDO::PARAM_STR);
$stmt->execute();
$version_list = $stmt->fetchAll();
?>
# RCK-<?=$_GET["RCK"]?>のバージョン一覧

<?php
foreach ($version_list as $version) {
	echo "- ";
	echo "[".$version["VERSION"]."]";
	echo "(https://rck.rumi-room.net/LLM/view.php?RCK=".$_GET["RCK"]."&V=".$version["ID"].")";
	echo "\n";
}
?>