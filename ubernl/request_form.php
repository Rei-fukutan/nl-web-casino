<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UberNL 申請フォーム</title>
</head>
<body>
    <!-- ▼2段階プルダウンメニューの例（市を選択すると区が出てくる） -->
<div class="pulldownset">

<!-- ========================================== -->
<!-- (※1)▼1段階目(メイン)のプルダウンメニュー -->
■カテゴリー選択：
<select class="mainselect">
   <option value="">カテゴリーを選択</option>
   <option value="mob_material">モブドロップ素材</option>
   <option value="boss_material">ボスドロップ素材</option>
   <option value="craft_material">クラフト素材</option>
   <option value="event_item">イベントアイテム</option>
   <option value="mining">採掘関係</option>
   <option value="stone">パワフル＆タフストーン</option>
   <option value="special">特典・消耗品</option>
   <option value="other">その他</option>
   <option value="other">その他</option>
</select>

<select id="mob_material" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="ラッテルの紋章">ラッテルの紋章</option>
   <option value="ゾンフィアビーフ">ゾンフィアビーフ</option>
   <option value="ゾンフィの心臓">ゾンフィの心臓</option>
   <option value="マイムネット">マイムネット</option>
   <option value="マイムファイダーの卵">マイムファイダーの卵</option>
   <option value="イレッジャーの皮膚">イレッジャーの皮膚</option>
   <option value="蛮族の脳みそ">蛮族の脳みそ</option>
   <option value="脆い骨">脆い骨</option>
   <option value="頑丈な骨">頑丈な骨</option>
   <option value="ゾンフィアの血">ゾンフィアの血</option>
   <option value="上質な革">上質な革</option>
   <option value="虚無の魂(赤)">虚無の魂(赤)</option>
   <option value="虚無の魂(青)">虚無の魂(青)</option>
   <option value="虚無の魂(黄)">虚無の魂(黄)</option>
   <option value="虚無(赤)">虚無(赤)</option>
   <option value="虚無(青)">虚無(青)</option>
   <option value="虚無(黄)">虚無(黄)</option>
   <option value="アンデットフィル">アンデットフィル</option>
   <option value="禍々しい石">禍々しい石</option>
   <option value="テラコッテ">テラコッテ</option>
   <option value="コーデイル">コーデイル</option>
   <option value="ヒャマブレイン">ヒャマブレイン</option>
   <option value="ヒャマーアイ">ヒャマーアイ</option>
   <option value="コーテット">コーテット</option>
   <option value="デコッテ">デコッテ</option>
   <option value="ポーリーロッド">ポーリーロッド</option>
   <option value="古代の歯車">古代の歯車</option>
   <option value="ワンドロイディア">ワンドロイディア</option>
   <option value="龍族の死骨">龍族の死骨</option>
   <option value="龍族の腸">龍族の腸</option>
   <option value="ヴァーファング">ヴァーファング</option>
   <option value="成れ果ての鱗">成れ果ての鱗</option>
   <option value="ガーディアンの目玉">ガーディアンの目玉</option>
   <option value="霊魂">霊魂</option>
   <option value="空虚">空虚</option>
   <option value="古びた骨">古びた骨</option>
   <option value="カオス・スパイン">カオス・スパイン</option>
   <option value="邪悪な金属">邪悪な金属</option>
   <option value="ドングリ">ドングリ</option>
   <option value="エノキコックス">エノキコックス</option>
   <option value="パウダースノー">パウダースノー</option>
   <option value="氷雷水晶">氷雷水晶</option>
   <option value="ティナイト">ティナイト</option>
   <option value="フラグメンターム">フラグメンターム</option>
</select>

<select id="boss_material" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="リー・ボーン">リー・ボーン</option>
   <option value="銀">銀</option>
   <option value="ダストストーン">ダストストーン</option>
   <option value="怨念石">怨念石</option>
   <option value="呪縛の魔導書">呪縛の魔導書</option>
   <option value="混血(龍)">混血(龍)</option>
   <option value="混血の魂">混血の魂</option>
   <option value="白き鱗">白き鱗</option>
   <option value="強化因子">強化因子</option>
</select>

<select id="craft_material" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="ボーンマス">ボーンマス</option>
   <option value="レアブレイン">レアブレイン</option>
   <option value="ゾンフィアビーフの肉塊">ゾンフィアビーフの肉塊</option>
   <option value="古代フォーラスの石板">古代フォーラスの石板</option>
   <option value="シルバーレザー">シルバーレザー</option>
   <option value="リモースロック">リモースロック</option>
   <option value="ファリーソウル">ファリーソウル</option>
   <option value="Pete18pete の頭">Pete18pete の頭</option>
   <option value="虚空">虚空</option>
   <option value="ヴィッシェラ">ヴィッシェラ</option>
   <option value="スカーレ">スカーレ</option>
   <option value="ドラゴンソウル">ドラゴンソウル</option>
</select>

<select id="event_item" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="Discord1000人記念チケット">Discord1000人記念チケット</option>
   <option value="Discord1000人記念 花火">Discord1000人記念 花火</option>
   <option value="Discord2000人記念チケット">Discord2000人記念チケット</option>
   <option value="Discord2000人記念 花火">Discord2000人記念 花火</option>
   <option value="深淵の輝石">深淵の輝石</option>
   <option value="虚空への鍵">虚空への鍵</option>
   <option value="深空の環">深空の環</option>
   <option value="マナサプライヤーⅠ">マナサプライヤーⅠ</option>
   <option value="マナサプライヤーⅡ">マナサプライヤーⅡ</option>
   <option value="バディキャンディ">バディキャンディ</option>
   <option value="シャッティンチョコレート">シャッティンチョコレート</option>
   <option value="メルプンクッキー">メルプンクッキー</option>
   <option value="バメルシャードケーキ">バメルシャードケーキ</option>
   <option value="カボチャの被り物">カボチャの被り物</option>
   <option value="Emm4_ の頭">Emm4_ の頭</option>
</select>

<select id="mining" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="マイナーズ装備Ⅰ 一式">マイナーズ装備Ⅰ 一式</option>
   <option value="マイナーズ装備Ⅱ 一式">マイナーズ装備Ⅱ 一式</option>
   <option value="マイナーズ装備Ⅲ 一式">マイナーズ装備Ⅲ 一式</option>
   <option value="ファリーピッケル">ファリーピッケル</option>
   <option value="レースドラゴピッケルⅠ">レースドラゴピッケルⅠ</option>
   <option value="レースドラゴピッケルⅡ">レースドラゴピッケルⅡ</option>
   <option value="レースドラゴピッケルⅢ">レースドラゴピッケルⅢ</option>
   <option value="レースドラゴピッケルⅣ">レースドラゴピッケルⅣ</option>
   <option value="レースドラゴピッケルⅤ">レースドラゴピッケルⅤ</option>
   <option value="ダペンズピッケルⅠ">ダペンズピッケルⅠ</option>
   <option value="ダペンズピッケルⅡ">ダペンズピッケルⅡ</option>
   <option value="ダペンズピッケルⅢ">ダペンズピッケルⅢ</option>
   <option value="ダペンズピッケルⅣ">ダペンズピッケルⅣ</option>
   <option value="ダペンズピッケルⅤ">ダペンズピッケルⅤ</option>
   <option value="ファリーロック 1st">ファリーロック 1st</option>
   <option value="ファリーロックマキシマム">ファリーロックマキシマム</option>
   <option value="リーズストーンの欠片 1st">リーズストーンの欠片 1st</option>
   <option value="リーズストーン">リーズストーン</option>
   <option value="リエンフォースロック 1st">リエンフォースロック 1st</option>
   <option value="リエンフォースロック（鑑定済み）">リエンフォースロック（鑑定済み）</option>
   <option value="オフェンシブナイト">オフェンシブナイト</option>
   <option value="オフェンシブクリスタル">オフェンシブクリスタル</option>
   <option value="オフェンシブジュエリー">オフェンシブジュエリー</option>
   <option value="ディフェンシブナイト">ディフェンシブナイト</option>
   <option value="ディフェンシブクリスタル">ディフェンシブクリスタル</option>
   <option value="ディフェンシブジュエリー">ディフェンシブジュエリー</option>
   <option value="コバルトストーンの原石">コバルトストーンの原石</option>
   <option value="コバルトストーン">コバルトストーン</option>
</select>

<select id="stone" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="エルフィンガーネット">エルフィンガーネット</option>
   <option value="オーガストレート">オーガストレート</option>
   <option value="月光石">月光石</option>
   <option value="岩魔石">岩魔石</option>
   <option value="炎鳥石">炎鳥石</option>
   <option value="水鬼石">水鬼石</option>
   <option value="雷霆石">雷霆石</option>
   <option value="嵐の石">嵐の石</option>
   <option value="星霊石">星霊石</option>
   <option value="蒼玉石">蒼玉石</option>
   <option value="フェニックスオパール">フェニックスオパール</option>
   <option value="翡翠石">翡翠石</option>
   <option value="妖石">妖石</option>
   <option value="極光石">極光石</option>
   <option value="光輝石">光輝石</option>
   <option value="ディープロック">ディープロック</option>
   <option value="魔氷の石">魔氷の石</option>
   <option value="龍鱗石">龍鱗石</option>
   <option value="地精石">地精石</option>
   <option value="風の石">風の石</option>
   <option value="森羅石">森羅石</option>
   <option value="太陽石">太陽石</option>
   <option value="鋼石">鋼石</option>
   <option value="黒瑪瑙">黒瑪瑙</option>
   <option value="天翔石">天翔石</option>
   <option value="安寧石">安寧石</option>
   <option value="岩盤石">岩盤石</option>
   <option value="風妖石">風妖石</option>
   <option value="疾風の石">疾風の石</option>
   <option value="翠玉石">翠玉石</option>
   <option value="鉄心石">鉄心石</option>
   <option value="不死鳥石">不死鳥石</option>
   <option value="縞瑪瑙">縞瑪瑙</option>
   <option value="木精の石">木精の石</option>
   <option value="防霊の石">防霊の石</option>
   <option value="セレスティン">セレスティン</option>
   <option value="瞬発精神の石">瞬発精神の石</option>
</select>

<select id="special" class="subbox">
   <option value="">アイテムを選択</option>
   <option value="ネバークリスタルの欠片">ネバークリスタルの欠片</option>
   <option value="ネバークリスタル">ネバークリスタル</option>
   <option value="経験値ブースト×1.1">経験値ブースト×1.1</option>
   <option value="経験値ブースト×1.2">経験値ブースト×1.2</option>
   <option value="経験値ブースト×1.5">経験値ブースト×1.5</option>
   <option value="採掘経験値ブースト×1.1">採掘経験値ブースト×1.1</option>
   <option value="採掘経験値ブースト×1.2">採掘経験値ブースト×1.2</option>
   <option value="採掘経験値ブースト×1.5">採掘経験値ブースト×1.5</option>
   <option value="クラスポイント獲得チケット">クラスポイント獲得チケット</option>
   <option value="属性ポイント再割り当てチケット">属性ポイント再割り当てチケット</option>
   <option value="プレイヤーメニュー">プレイヤーメニュー</option>
</select>

<select id="" class="subbox">
   <option value="">アイテムを選択</option>
   <option value=""></option>
   <option value=""></option>
</select>

<select id="" class="subbox">
   <option value="">アイテムを選択</option>
   <option value=""></option>
   <option value=""></option>
</select>

<!-- ====================================================== -->
<!-- (※5)▼項目「その他」に対応する2段階目(サブ)のボックス -->
<span id="other" class="subbox">
   自由入力：<input type="text" value="" size="15">
</span>

</div>
</body>
</html>

<style>
/* ▼プルダウンメニューを囲む枠の装飾 */
.pulldownset {
   border: 3px double #0000cc;  /* 青色の二重線(3px) */
   background-color: #eeeeff;   /* 背景色：淡い青色 */
   margin: 1em 0px;             /* 外側の余白：上下に1文字分 */
   padding: 1em;                /* 内側の余白：周囲に1文字分 */
   overflow: auto;              /* はみ出る場合は自動調整(スクロールバーを表示) */
}
/* ▼プルダウンメニューそのものの装飾 */
select {
   font-size: 1.2em;   /* 項目の文字サイズを1.2倍に */
}
</style>

<script type="text/javascript">
// ▼HTMLの読み込み直後に実行：
document.addEventListener('DOMContentLoaded', function() {

   // ▼2階層目の要素を全て非表示にする
   var allSubBoxes = document.getElementsByClassName("subbox");
   for( var i=0 ; i<allSubBoxes.length ; i++) {
      allSubBoxes[i].style.display = 'none';
   }

});

// ▼HTMLの読み込み直後に実行：
document.addEventListener('DOMContentLoaded', function() {

// ▼全てのプルダウンメニューセットごとに処理
var mainBoxes = document.getElementsByClassName('pulldownset');
for( var i=0 ; i<mainBoxes.length ; i++) {

   var mainSelect = mainBoxes[i].getElementsByClassName("mainselect");   // 1階層目(メイン)のプルダウンメニュー（※後でvalue属性値を参照するので、select要素である必要があります。）
   mainSelect[0].onchange = function () {
      // ▼同じ親要素に含まれているすべての2階層目(サブ)要素を消す
      var subBox = this.parentNode.getElementsByClassName("subbox");   // 同じ親要素に含まれる.subbox（※select要素に限らず、どんな要素でも構いません。）
      for( var j=0 ; j<subBox.length ; j++) {
         subBox[j].style.display = 'none';
      }

      // ▼指定された2階層目(サブ)要素だけを表示する
      if( this.value ) {
         var targetSub = document.getElementById( this.value );   // 「1階層目のプルダウンメニューで選択されている項目のvalue属性値」と同じ文字列をid属性値に持つ要素を得る
         targetSub.style.display = 'inline';
      }
   }

}

});
</script>