# 本番（iCLUSTA+）のサーバーに手で置くもの

## iclusta-htaccess.txt

本番サーバーの一番上にある `.htaccess` の中身の控えです。

- 上の3行は、iCLUSTA+ にもとからある「http で来た人を https に転送する」設定です。消さないでください
- その下は、旧サイトのページ（company.html など）を、新しいサイトの同じ内容のページへ転送する設定です（2026年12月）
- 「本番（iCLUSTA+）へ送る」の仕組みは `.htaccess` を送りません。サーバーの `.htaccess` は、WinSCP で手で書き換えます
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
