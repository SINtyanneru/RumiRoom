<?php
header("Content-Type: text/plain; charset=UTF-8");

if (isset($_GET["RCK"]) == false || isset($_GET["V"]) == false) {
	?>
	# RCK LLM向けページ
	エラーです。URLパラメーターに`RCK`と`V`が必要ですが、ありませんでした。

	[LLM向けページトップ(https://rck.rumi-room.net/LLM/)から参照してください。
	<?php
	exit;
}

require_once(__DIR__."/../../env.php");

$stmt = $sql->prepare("SELECT * FROM `RCK_ARTICLE` WHERE `ID` = :id;");
$stmt->bindValue(":id", $_GET["RCK"]);
$stmt->execute();
$article = $stmt->fetch();

$stmt = $sql->prepare("SELECT * FROM `RCK_VERSION` WHERE `ID` = :id;");
$stmt->bindValue(":id", $_GET["V"], PDO::PARAM_STR);
$stmt->execute();
$version = $stmt->fetch();

if ($article == false || $version == false) {
	?>
# RCK LLM向けページ
エラーです。指定された規格書が見つかりませんでした。

[LLM向けページトップ(https://rck.rumi-room.net/LLM/)から参照してください。
	<?php
}
?>
# RCK-<?=$article["ID"]?>-<?=$version["VERSION"]?>

RCKの<?=$article["ID"]?>、バージョン<?=$version["VERSION"]?>です。

なお、RCK本文はreStructuredTextを用いて記述されているため、各自で変換するか、そのまま読んでください。

わたしとしては、サブエージェントに変換させた上で読むことを推奨します。

下記に規格書を提示します。
```
<?=$version["TEXT"]?>
```