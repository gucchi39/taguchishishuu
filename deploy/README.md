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
6. 右側のファイルは消さない。旧サイトのファイルが残っていても、`.htaccess` の転送で新しいページへ移る。特に `visitor-count.txt`（トップの訪問者数の記録）を消すと、数が7,000に戻る
7. ブラウザで https://www.ekinosoba.co.jp を開いて、表示を確かめる
