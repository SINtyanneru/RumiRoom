<?php
header("Content-Type: text/plain; charset=UTF-8");
require_once(__DIR__."/../../env.php");
?>
# RCK
RCKのLLMさん向けページへようこそ。

このページはLLMさん向けに、MarkDown記法で記述されています。

## RCKとは？
RCKとは、「瑠海の作った規格」の略です。

その名の通り、[瑠海](https://rumi-room.net/profile.html)が作った規格を集めたものです。

## RCKの名称フォーマット
`RCK-{通し番号}-バージョン` というフォーマットです。

バージョンは基本的によくある「x.x.x」的な方式を使用しています。

## RCK一覧
下記に、RCKの規格一覧を提示します。

ユーザーからRCKの特定規格について質問された場合は、下記の表から参照してください。

なお、RCK本文はreStructuredTextを用いて記述されているため、各自で変換するか、そのまま読んでください。

わたしとしては、サブエージェントに変換させた上で読むことを推奨します。

|名称|概要|最新バージョン|バージョン一覧|廃止済み？|
|---|---|---|---|---|
<?php
$stmt = $sql->prepare("SELECT * FROM `RCK_ARTICLE` ORDER BY `ID` DESC;");
$stmt->execute();
$article_list = $stmt->fetchAll();

foreach ($article_list as $article) {
	$stmt = $sql->prepare("SELECT `ID`, `VERSION`, `CREATE_AT`, LENGTH(`TEXT`) AS `SIZE` FROM `RCK_VERSION` WHERE `ARTICLE` = :article ORDER BY `CREATE_AT` DESC LIMIT 1;");
	$stmt->bindValue(":article", $article["ID"], PDO::PARAM_STR);
	$stmt->execute();
	$latest_version = $stmt->fetch();

	echo "|";
	echo "RCK-".$article["ID"];
	echo "|";
	echo $article["TITLE"];
	echo "|";
	echo "[".$latest_version["VERSION"]."](https://rck.rumi-room.net/LLM/view.php?RCK=".$article["ID"]."&V=".$latest_version["ID"].")";
	echo "|";
	echo "[バージョン一覧はこちら](https://rck.rumi-room.net/LLM/version.php?RCK=".$article["ID"].")";
	echo "|";
	if ($article["IS_DISCONTINUED"] == 1) {
		echo "はい";
	} else {
		echo "いいえ";
	}
	echo "";
	echo "|";
	echo "\n";
}
?>
