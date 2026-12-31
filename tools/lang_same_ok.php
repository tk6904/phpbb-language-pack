<?php
/**
 * 英語版と同じ値のままでよい文言（lang_verify.php の「7. 訳抜け」の除外リスト）
 *
 *   'ファイル' => array('キー' => '英文')      入れ子のキーは 'datetime[MERIDIEM][AM]' と書く
 *
 * 固有名詞、略語、単位、書式、コード例だけを登録する。
 * 英文まで一致したときだけ除外するので、上流で英文が変わると再び警告される。
 * 「UTC+9」型の値は lang_verify.php 側の規則で除外している。
 */
return array(
	'acp/attachments.php' => array(
		'ATTACH_ID' => 'ID',
	),
	'acp/board.php' => array(
		'AUTH_PROVIDER_OAUTH_TITLE' => 'OAuth',
		'CLASS_B' => 'A.B',
		'CLASS_C' => 'A.B.C',
		'COPPA' => 'COPPA',
		'LDAP' => 'LDAP',
		'LDAP_UID' => 'LDAP <var>uid</var>',
		'SMTP_CRAM_MD5' => 'CRAM-MD5',
		'SMTP_DIGEST_MD5' => 'DIGEST-MD5',
		'SMTP_LOGIN' => 'LOGIN',
		'SMTP_PLAIN' => 'PLAIN',
		'SMTP_POP_BEFORE_SMTP' => 'POP-BEFORE-SMTP',
	),
	'acp/common.php' => array(
		'ACP_CAPTCHA' => 'CAPTCHA',
	),
	'acp/language.php' => array(
		'LANGUAGE_PACK_ISO' => 'ISO',
	),
	'acp/permissions.php' => array(
		'ACL_NEVER' => 'Never', // 説明文が NEVER を用語として使っている
	),
	'acp/posting.php' => array(
		'BBCODE_USAGE_EXAMPLE' => '[highlight={COLOR}]{TEXT}[/highlight]<br /><br />[font={SIMPLETEXT1}]{SIMPLETEXT2}[/font]',
		'HTML_REPLACEMENT_EXAMPLE' => '&lt;span style="background-color: {COLOR};"&gt;{TEXT}&lt;/span&gt;<br /><br />&lt;span style="font-family: {SIMPLETEXT1};"&gt;{SIMPLETEXT2}&lt;/span&gt;',
	),
	'captcha_qa.php' => array(
		'CAPTCHA_QA' => 'Q&amp;A',
	),
	'captcha_recaptcha.php' => array(
		'CAPTCHA_RECAPTCHA' => 'reCaptcha v2',
		'CAPTCHA_RECAPTCHA_V3' => 'reCaptcha v3',
		'RECAPTCHA_V3_METHOD_CURL' => 'cURL',
		'RECAPTCHA_V3_METHOD_POST' => 'POST',
		'RECAPTCHA_V3_METHOD_SOCKET' => 'Socket',
	),
	'common.php' => array(
		'AIM' => 'AIM',
		'AUTH_PROVIDER_OAUTH_SERVICE_BITLY' => 'Bitly',
		'AUTH_PROVIDER_OAUTH_SERVICE_FACEBOOK' => 'Facebook',
		'AUTH_PROVIDER_OAUTH_SERVICE_GOOGLE' => 'Google',
		'AUTH_PROVIDER_OAUTH_SERVICE_TWITTER' => 'X',
		'BCC' => 'BCC',
		'BUTTON_PM' => 'PM',
		'BYTES_SHORT' => 'B',
		'COOKIE_CONSENT_HREF' => 'http://cookiesandyou.com',
		'DIRECTION' => 'ltr',
		'FACEBOOK' => 'Facebook',
		'FAQ' => 'FAQ',
		'GB' => 'GB',
		'GIB' => 'GiB',
		'ICQ' => 'ICQ',
		'JABBER' => 'Jabber',
		'KB' => 'KB',
		'KIB' => 'KiB',
		'MB' => 'MB',
		'MCP_SHORT' => 'MCP',
		'MIB' => 'MiB',
		'NA' => 'N/A',
		'NOTIFICATION_REFERENCE' => '"%1$s"',
		'PIXEL' => 'px',
		'PM' => 'PM',
		'POST_BY_AUTHOR' => 'by', // 投稿者名と通報者名の両方の前に付くので「投稿者」と訳せない
		'POWERED_BY' => 'Powered by %s',
		'SKYPE' => 'Skype',
		'TB' => 'TB',
		'TIB' => 'TiB',
		'TWITTER' => 'X',
		'WHOIS' => 'Whois',
		'YEAR_MONTH_DAY' => '(YYYY-MM-DD)',
		'YOUTUBE' => 'YouTube',
		'datetime[MERIDIEM][AM]' => 'AM',
		'datetime[MERIDIEM][PM]' => 'PM',
		'datetime[MERIDIEM][am]' => 'am',
		'datetime[MERIDIEM][pm]' => 'pm',
		'default_dateformat' => 'D M d, Y g:i a',
	),
	'install.php' => array(
		'CONFIG_SITENAME' => 'yourdomain.com',
		'DB_OPTION_MSSQLNATIVE' => 'MSSQL Server 2005+ [ Native ]',
		'DB_OPTION_MSSQL_ODBC' => 'MSSQL Server 2000+ via ODBC',
		'DB_OPTION_MYSQLI' => 'MySQL with MySQLi Extension',
		'DB_OPTION_ORACLE' => 'Oracle',
		'DB_OPTION_POSTGRES' => 'PostgreSQL',
		'DB_OPTION_SQLITE3' => 'SQLite 3',
		'LICENSE_TITLE' => 'General Public License',
	),
	'plupload.php' => array(
		'PLUPLOAD_NOT_APPLICABLE' => 'N/A',
	),
	'posting.php' => array(
		'BBCODE_D_HELP' => 'Flash: [flash=width,height]http://url[/flash]',
	),
	'ucp.php' => array(
		'AVATAR_DRIVER_GRAVATAR_TITLE' => 'Gravatar',
		'NOTIFICATION_METHOD_JABBER' => 'Jabber',
	),
);
