# 本番（iCLUSTA+）のサーバーに手で置くもの

## iclusta-htaccess.txt

本番サーバーの一番上にある `.htaccess` の中身の控えです。

- 上の3行は、iCLUSTA+ にもとからある「http で来た人を https に転送する」設定です。消さないでください
- その下は、旧サイトのページ（company.html など）を、新しいサイトの同じ内容のページへ転送する設定です（2026年12月）
- 「本番用のファイルを作る（iCLUSTA+）」で作るファイルに `.htaccess` は入りません。サーバーの `.htaccess` は、WinSCP で手で書き換えます
- 書き換えたら、この控えも同じ中身に直してください

| 旧ページ | 転送先 |
|---|---|
| company.html、concept.html | /about/（会社案内） |
| access.html | /about/#access（会社案内のアクセス） |
| contact.html | /contact/ |
| recruit.html | /recruit/ |
| privacy.html | /privacy/ |
| news2.html（中身は FAQ） | /faq/ |
| service.html、itemlist.html | /service/ |
| syotai.html（刺繍書体の見本） | /guide/（書体見本のページは新しいサイトにない） |
| news.html、blog.html、law.html、posts/ の中 | /（トップ） |
| index.html | 転送しない（新しいトップで上書きされる） |

## 本番へ送る手順（WinSCP で手で送る）

FTP のパスワードは GitHub に預けません（naoki-t のメールのパスワードと共通のため）。本番へは次の手順で送ります。

1. GitHub のリポジトリの「Actions」→ 左の「本番用のファイルを作る（iCLUSTA+）」→ 右の「Run workflow」→ 緑の「Run workflow」を押す
2. 1〜2分で緑のチェックが付いたら、その実行を開き、下の「Artifacts」の `honban-site` を押して zip をダウンロードする（30日で消える）
3. zip を右クリック →「すべて展開」でフォルダにする
4. WinSCP で「iCLUSTA+」にログインする。左側（パソコン）で、展開したフォルダの中に入る
5. 左側のファイルを全部選んで、右側（サーバーの `/`）へドラッグする。上書きの確認には「すべてはい」
6. 右側のファイルは消さない。旧サイトのファイルが残っていても、`.htaccess` の転送で新しいページへ移る
7. ブラウザで https://www.ekinosoba.co.jp を開いて、表示を確かめる

## 公開したあとにやること（チェックリスト）

2026年12月11日に、本番を新しいサイトへ切り替えた。旧ページ（company.html など）からの転送も動いている。

- [x] Google ビジネスプロフィールの「ウェブサイト」が、トップ（https://www.ekinosoba.co.jp）に飛ぶことを確かめた（2026年12月11日）
- [ ] 2〜4週間、ときどき「筑西市 刺繍」「タグチ刺繍ネーム」などで検索して、順位と、検索結果に出る住所（旧ページか新しいページか）を見ておく
- [ ] Google Search Console に登録する（必須ではない。登録すると、新しいページを早めに Google に知らせられ、検索での表示回数やエラーが見られる）
  - 登録の方式は「URL プレフィックス」で、確認用のファイルを WinSCP でサーバーに置くやり方にする（DNS の設定にはさわらない）
  - 登録したら、サイトマップ https://www.ekinosoba.co.jp/sitemap-index.xml を送る
  - 順位が下がったままなら、まず Search Console で原因を調べる
- [ ] 刺繍書体の見本のページ（旧サイトの syotai.html）にあたるページを、新しいサイトに作るか決める（今は刺繍加工ガイドへ転送している）
- [ ] 落ち着いたら、サーバーに残っている旧サイトのファイルを消すか決める（消しても転送は動く。バックアップは「旧サイト_バックアップ_20261211」にある）
  - 消してよいのは、旧サイトだけのもの：company.html・concept.html・access.html・contact.html・recruit.html・privacy.html・news2.html・service.html・itemlist.html・syotai.html・news.html・blog.html・law.html・navigation.js・style.css・img・posts・il20150731164526
  - **index.html は消さない**（新しいサイトのトップ。旧サイトのものを上書きして使っている）。「*.html をまとめて消す」はしない
  - 新しいサイトのファイル（index.html・about などのフォルダ・_astro・images・favicon・sitemap・robots.txt）と、.htaccess・.well-known・_cgidata・Home・.ftpaccess も消さない
