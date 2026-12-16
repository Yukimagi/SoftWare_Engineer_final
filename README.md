# RMS 租屋管理系統

## ●開發者介紹:
#### 指導教授:
#####          林文揚  
#### 組長:
##### A1105505 林彧頎
#### 組員:
##### A1105511 楊宗熹
##### A1105524 吳雨宣
##### A1105539 鄭玥晋
##### A1105545 潘妤揚
##### A1105549 杜佩真

### ●因為有個資問題，因此connection請額外設定:
#### 1.請在SoftWare_Engineer_final/資料夾中添加connection.php
```php
    <?php
    //連結資料庫
    $location="localhost";//連結本機
    $account="";//帳號
    $password="";//密碼
    if(isset($location)&&isset($account)&&isset($password))
    {
        $link=mysql_pconnect($location,$account,$password);//mysql_pconnect連結狀況給link
        if(!$link)
        {
            echo'無法連結資料庫';
            exit();
        }
        else{
            mysql_select_db("rentsystem");
            echo '';
        }
    }
    ?>
```
#### 2.請在SoftWare_Engineer_final/資料夾中添加另一個connection.php(由於此連接方式與1不同，此使用binding方法，因此需要額外連結)
```php
<?php
$DB_severname = 'localhost';
$DB_username = '';
$DB_password = '';
$DB_database = 'rentsystem';
try{
    $conn = new PDO("mysql:host=$DB_severname;dbname=$DB_database", $DB_username, $DB_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch (PDOException $e){
    echo "資料庫連接失敗" . $e->getMessage();
}
```
### ●本系統環境的版本說明:
#### ●本系統特色:
##### 解決sql injection 資安問題
##### 交流平台-提供使用者線上交流與租屋物件評價
##### 廣告-提供使用者快速搜尋適合的租屋物件
##### 訪談系統-租屋訪談紀錄
##### 系統管理員-在各個子系統皆有相關的操作，特別是可以對權限與狀態(目前是否可繼續使用此帳號)做處理</p>
#### ●本系統資料庫伺服器:
##### 伺服器: localhost via TCP/IP
##### 伺服器類別: MySQL
##### 伺服器版本: 5.7.17-log - MySQL Community Server (GPL)
##### 協定版本: 10
##### 伺服器字元集: UTF-8 Unicode (utf8)
#### ●網頁伺服器:
##### Apache/2.4.25 (Win32) OpenSSL/1.0.2j PHP/5.6.30
##### PHP 版本： 5.6.30
#### ●phpMyAdmin:
##### 版本資訊: 4.6.6

## 私密設定與 API Key

先在供應商管理頁撤銷曾經公開的憑證；刪除程式碼或 Git 歷史不會撤銷憑證。只使用你有權限且仍在使用的專案，已停權或不再使用的 Google 專案不要建立替代 key。

1. 複製 `.env.example` 為 `.env`，用本機編輯器填入自己的值；不要把真實值寫進程式碼、README、前端 bundle 或截圖。
2. `.env` 不會自動被所有程式載入。已有 `load_dotenv()` 的 Python 入口會依原設定讀取；其他入口先將變數載入目前 shell，再啟動程式。
3. Bash（在專案根目錄）：`set -a; . ./.env; set +a`。PowerShell 可用 `$env:VARIABLE_NAME = Read-Host "Private value"` 在目前工作階段設定；請勿在指令歷史直接貼入金鑰。不要輸出或記錄環境變數的值。
4. 每個子專案有自己的 `.env.example` 時，在相同資料夾複製為 `.env`；保持原先執行目錄。Production 使用部署平台的 private environment/secret 設定。

這個專案使用 MySQL 帳密，不需要供應商 API key。請由自己的資料庫管理員提供最小權限帳號與密碼，於 PHP/Web server 環境填入 `DB_PASSWORD`。不要把 .env 放入可下載的 Web 目錄；PHP 不會自動解析 .env，須由服務管理器／部署平台注入變數。既有 host/user/database 行為保留，應另由管理員檢查帳號權限並輪替暴露密碼。

### 提交前檢查

安裝 pre-commit 後執行 `pre-commit install`。本專案使用 Gitleaks v8.30.1，輸出全部遮蔽，不驗證金鑰有效性。完整歷史可執行 `gitleaks git --redact=100 --log-opts="--all --full-history -m" .`；目前檔案可執行 `gitleaks dir --redact=100 .`。GitHub Actions 使用相同固定版本及 checksum。公開 Firebase client config 的規則例外僅限該類 config 路徑與 current_key 欄位，不能當成 restrictions 已檢查或憑證已撤銷的證明。
