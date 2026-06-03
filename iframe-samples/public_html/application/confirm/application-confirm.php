<!DOCTYPE html>

<html lang="ja">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0"> <!--レスポンシブ-->
		<link rel="stylesheet" href="../../reset.css">
		<link rel="stylesheet" href="../../index.css">
		<link rel="stylesheet" href="../application.css">
		<link rel="stylesheet" href="application-confirm.css">
		<link rel="stylesheet" href="result/mail-failure.css">
	</head>
	
	<body>
		<?php
		  mb_language("Japanese");  //日本語対応の対策、UTF-8
		  mb_internal_encoding("UTF-8");

		//htmlからの取得項目 
			$name = htmlspecialchars($_POST['Name'] ,ENT_QUOTES ,"UTF-8" ); //htmlspecialchars()クロスサイト・スクリプティング（XSS）対策 
			$furigana = htmlspecialchars($_POST['Furigana'] ,ENT_QUOTES ,"UTF-8" );
		
			$sex = htmlspecialchars($_POST['Sex'] ,ENT_QUOTES ,"UTF-8" );
		
			$year = htmlspecialchars($_POST['Year'] ,ENT_QUOTES ,"UTF-8" );
			$month = htmlspecialchars($_POST['Month'] ,ENT_QUOTES ,"UTF-8" );
			$day = htmlspecialchars($_POST['Day'] ,ENT_QUOTES ,"UTF-8" );
		
			$birthday = $year."年　" .$month ."月" .$day ."日";
		
			$yourMail = htmlspecialchars($_POST['YourMail'] ,ENT_QUOTES ,"UTF-8" );
			$tel = htmlspecialchars($_POST['Tel'] ,ENT_QUOTES ,"UTF-8" );
		
			$prefectures = htmlspecialchars($_POST['Prefectures'] ,ENT_QUOTES ,"UTF-8" );
		  	$municipalities = htmlspecialchars($_POST['Municipalities'] ,ENT_QUOTES ,"UTF-8" );
			$address = htmlspecialchars($_POST['Address'] ,ENT_QUOTES ,"UTF-8" );
		
			$streetAddress = $prefectures .$municipalities .$address;
		
			$experience = htmlspecialchars($_POST['Experience'] ,ENT_QUOTES ,"UTF-8" );
			$driver_Licence = htmlspecialchars($_POST['D_Licence'] ,ENT_QUOTES ,"UTF-8" );
			$other = htmlspecialchars($_POST['Other'] ,ENT_QUOTES ,"UTF-8" );
		
			$supplement = htmlspecialchars($_POST['Supplement'] ,ENT_QUOTES ,"UTF-8" );

		 if(isset($name, $furigana, $year, $month, $day, $yourMail, $tel, $prefectures, $municipalities)){
//もし正常に値が取得できた場合、確認画面を表示
			  echo "
				<header class=\"header\">
					<div class=\"header-img__link\">
						<a href=\"../../index.html\">
							<img src=\"../../img/griffin-banner.png\" alt=\"株式会社ケーワングリフィン\">
						</a>
					</div>
					<div class=\"header-side__position\">
						<div class=\"header-estimate\">
							<a class=\"header-estimate__decoration\" href=\"../../quote/quote.html\">お見積り</a>
						</div>
						<div class=\"header-contact\">
							<p class=\"header-contact__time\">受付時間：9:00~18:00</p>
							<p class=\"header-contact__tel\">TEL：<a href=\"tel:090-9841-5456\">090-9841-5456</a></p>
						</div>
					</div>
				</header>

		<!--ナビゲーション-->
		
			<nav class=\"nav-menu\">	
				<ul class=\"nav-menu__list\">
					<li>
						<a href=\"../../service/service.html\">サービス内容</a>
					</li>
					<li>
						<a href=\"../../recruit/recruit.html\">採用情報</a>
					</li>
					<li>
						<a href=\"../../FAQ/FAQ.html\">よくある質問</a>
					</li>
					<li>
						<a href=\"../../contact/contact.html\">お問い合わせ</a>
					</li>
				</ul>	
			</nav>

		<!--問い合わせイメージ-->
			
			<div class=\"application-image\">
				<img src=\"../../img/contact-image.png\" alt=\"お問い合わせ\">
				<h1 class=\"application-image__title\">応募画面</h1>
			</div>
		<!--メインコンテンツ-->
			<section class=\"application\">
				<p>※メッセージの送信はまだ完了しておりません。</p>
				<p>以下の内容でお間違いないか、ご確認ください。</p>

		<!--フォーム-->
				<h2 class=\"application-form__title\">入力フォーム</h2>

				<form action=\"result/application-mail_result.php\" method=\"post\" name=\"form\">
					<table class=\"application-form\">

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								氏名
							</th>
							<td class=\"application-form__data\">
								$name
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								ふりがな
							</th>
							<td class=\"application-form__data\">
								$furigana
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								性別
							</th>
							<td class=\"application-form__data\">
								$sex
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								生年月日
							</th>
							<td class=\"application-form__data\">
								$birthday
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								メールアドレス
							</th>
							<td class=\"application-form__data\">
								$yourMail
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								電話番号
							</th>
							<td class=\"application-form__data\">
								$tel
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								都道府県
							</th>
							<td class=\"application-form__data\">
								$prefectures
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								市区町村
							</th>
							<td class=\"application-form__data\">
								$municipalities
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								番地<br>マンション名など
							</th>
							<td class=\"application-form__data\">
								$address
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">
								経験・資格
							</th>
							<td class=\"application-form__data english-escape\">
								・$experience <br>
								・普通自動車運転免許：$driver_Licence <br><br>
								[その他] <br> $other
							</td>
						</tr>

						<tr class=\"application-form__row\">
							<th class=\"application-form__head\">備考欄</th>
							<td class=\"application-form__data english-escape\">
								$supplement
							</td>
						</tr>

					</table>
					
					<input type=\"hidden\" name=\"Name\" value=\"$name\">
					<input type=\"hidden\" name=\"Furigana\" value=\"$furigana\">
					<input type=\"hidden\" name=\"Sex\" value=\"$sex\">
					<input type=\"hidden\" name=\"Birthday\" value=\"$birthday\">
					<input type=\"hidden\" name=\"YourMail\" value=\"$yourMail\">
					<input type=\"hidden\" name=\"Tel\" value=\"$tel\">
					<input type=\"hidden\" name=\"StreetAddress\" value=\"$streetAddress\">
					<input type=\"hidden\" name=\"Experience\" value=\"$experience\">
					<input type=\"hidden\" name=\"Driver_Licence\" value=\"$driver_Licence\">
					<input type=\"hidden\" name=\"Other\" value=\"$other\">
					<input type=\"hidden\" name=\"Supplement\" value=\"$supplement\">

					<div class=\"application-form__return\">
						<a href=\"../application.html\">入力画面へ戻る</a>
					</div>
					<div class=\"application-form__submit\">
						<input type=\"submit\" value=\"応募ボタン\"/>
					</div>

				</form>
			</section>
		<!--フッター-->
			<footer class=\"footer\">
				<ul class=\"footer-category\">
					<li class=\"footer-category__item footer-category__bar\"><a class=\"\" href=\"../../index.html\">トップページ</a></li>
					<li class=\"footer-category__item footer-category__bar\"><a href=\"../../company/company.html\">会社情報</a></li>
					<li class=\"footer-category__item footer-category__bar\"><a href=\"../../recruit/recruit.html\">採用情報</a></li>
					<li class=\"footer-category__item\"><a href=\"../../contact/contact.html\">お問い合わせ</a></li>
				</ul>
			</footer>
		";
	 } else {
//もし正常に値が取得できなかった場合、やり直し画面を表示
			echo '
				<h1 class="mail-fail">メール送信に失敗しました</h1>

				<div class="mail-text">
					<p>お手数ですが、メインページへ戻り再度ご入力をお願い致します。<br><br></p>
					<p class="mail-supplement">
					※サーバーが混み合っている可能性があります。<br>
					時間を置いてからのご入力をお試しください。
					</p>
					<br>
					<a class="return" href="../../contact/contact.html">お問い合せ画面へ戻る</a>
				</div>
				<hr>';
	};
		?>
	</body>
	
</html>