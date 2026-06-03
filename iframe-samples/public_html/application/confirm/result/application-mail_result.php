<!DOCTYPE html>

<html lang="ja">
  <head>
	 <meta charset="utf-8" />
	 <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0"> <!--レスポンシブ-->
	 <link rel="stylesheet" href="../../../reset.css">
	 <link rel="stylesheet" href="../../../index.css">
	 <link rel="stylesheet" href="mail-success.css">
	 <link rel="stylesheet" href="mail-failure.css">
  </head>
	
  <body>
    <?php
      mb_language("Japanese");  //日本語対応の対策、UTF-8
      mb_internal_encoding("UTF-8");
	  
	//htmlからの取得項目 
	  $name = htmlspecialchars($_POST['Name'] ,ENT_QUOTES ,"UTF-8" ); //htmlspecialchars()クロスサイト・スクリプティング（XSS）対策 
	  $furigana = htmlspecialchars($_POST['Furigana'] ,ENT_QUOTES ,"UTF-8" );
	  $sex = htmlspecialchars($_POST['Sex'] ,ENT_QUOTES ,"UTF-8" );
	  $birthday = htmlspecialchars($_POST['Birthday'] ,ENT_QUOTES ,"UTF-8" );
	  $yourMail = htmlspecialchars($_POST['YourMail'] ,ENT_QUOTES ,"UTF-8" );
	  $tel = htmlspecialchars($_POST['Tel'] ,ENT_QUOTES ,"UTF-8" );
	  $streetAddress= htmlspecialchars($_POST['StreetAddress'] ,ENT_QUOTES ,"UTF-8" );
	  $experience = htmlspecialchars($_POST['Experience'] ,ENT_QUOTES ,"UTF-8" );
	  $driver_Licence = htmlspecialchars($_POST['Driver_Licence'] ,ENT_QUOTES ,"UTF-8" );
	  $other = htmlspecialchars($_POST['Other'] ,ENT_QUOTES ,"UTF-8" );
	  $supplement = htmlspecialchars($_POST['Supplement'] ,ENT_QUOTES ,"UTF-8" );
	//入力項目チェックここまで  
	  
	//メール本文の表示形式設定
	  $text_name = "[氏名] " ."\n" .$name;
	  $text_furigana = "[ふりがな] " ."\n" .$furigana;
	  $text_sex = "[性別] " ."\n" .$sex;
	  $text_birthday = "[生年月日] " ."\n" .$birthday;
	  $text_yourMail = "[メールアドレス] " ."\n" .$yourMail;
	  $text_tel = "[電話番号]" ."\n" .$tel;
	  $text_streetAddress = "[住所]" ."\n" .$streetAddress;
	  $text_skill = "[経験・スキル]" ."\n" ."・" .$experience ."\n" ."・運転免許：" .$driver_Licence ."\n\n" ."・その他の資格や技術" ."\n" .$other;
	  $text_supplement = "[備考]" ."\n" .$supplement;
	 
	//メール送信関数の引数設定
	  $to = "kusano_m_2683@yahoo.co.jp";
	  $title = "ホームページからの求人応募"; 
	  $text = $text_name ."\n\n" .$text_furigana ."\n\n" .$text_sex ."\n\n" .$text_birthday ."\n\n" .$text_tel ."\n\n" .$text_yourMail ."\n\n" .$text_streetAddress ."\n\n" .$text_skill ."\n\n\n" .$text_supplement ."\n\n"; 
	  $from = "From: $yourMail";
	  
      if(mb_send_mail($to, $title, $text, $from)){
		 echo "
		  	<header class=\"header\">
				<div class=\"header-img__link\">
					<a href=\"../../../index.html\">
						<img src=\"../../../img/griffin-banner.png\" alt=\"株式会社ケーワングリフィン\">
					</a>
				</div>
			</header>

			<main>
				<h1 class=\"mail-done\">メール送信が完了しました</h1>

				<div class=\"mail-text\">
					<p>お問い合わせありがとうございます。<br><br>
						内容を確認の上、<br>改めてご連絡させていただきますので、少々お待ちください。
					</p>
					<br>
					<p>【株式会社ケーワングリフィン】</p>
					<p class=\"mail-supplement\">
						※1週間ほど経過後も返信がない場合、メールが受信されていない可能性がございますので、<br>お手数をお掛けしますが、もう一度「問い合わせフォーム」のご入力をお願い致します。
					</p>
					<br>
					<a class=\"return\" href=\"../../../index.html\">メインページへ戻る</a>
				</div>
			</main>
			<hr>"; 
	  } else {
        echo "
			<header class=\"header\">
				<div class=\"header-img__link\">
					<a href=\"../../../index.html\">
						<img src=\"../../../img/griffin-banner.png\" alt=\"株式会社Griffin\">
					</a>
				</div>
			</header>

			<main>
				<h1 class=\"mail-fail\">メール送信に失敗しました</h1>

				<div class=\"mail-text\">
					<p>
						お手数ですが<br>フォーム画面戻り、再度ご入力をお願い致します。<br>
					</p>
					<br>
					<p>【株式会社ケーワングリフィン】</p>
					<p class=\"mail-supplement\">
						※サーバーが混み合っている可能性があります。
						時間を置いてからのご入力をお試しください。
					</p>
					<br>
					<a class=\"return\" href=\"../../../application/application.html\">入力フォームへ戻る</a>
				</div>
			</main>
			<hr>";
	  	};
	 ?>
  </body>
	
</html>