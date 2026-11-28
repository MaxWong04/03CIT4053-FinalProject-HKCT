# Part II 实现说明（HKCS 动态网站 · PHP + XML）

> 这份说明可直接用于演示幻灯片里的「数据设计」「表单校验」「忘记密码流程」三页。

## 1. 一次请求发生了什么

```text
浏览器 → Apache(XAMPP) → PHP 页面
        → includes/header.php   (加载 data.php → 读取 XML → 输出导航)
        → 页面自身逻辑          (校验 / 读写 XML / 跳转)
        → includes/footer.php
```

所有页面都不直接碰 XML，而是经过 `includes/xml_helper.php`；所有页面都不直接碰 `SimpleXML`，而是拿到普通 PHP 数组。这样改一处存储逻辑，全站生效。

## 2. 目录与文件职责

| 路径 | 作用 |
| --- | --- |
| `data/events.xml` | 活动/课程（列表页、详情页、首页的数据源，相当于 items 表） |
| `data/faqs.xml` | FAQ 问答（相当于 faqs 表） |
| `data/users.xml` | 注册会员（密码只存 bcrypt 哈希） |
| `data/messages.xml` | 联系表单留言（含 created_at、status） |
| `data/codes.xml` | 忘记密码的验证码（含 expires_at、tries） |
| `includes/config.php` | 站点常量、验证码策略、Gmail SMTP 账号 |
| `includes/xml_helper.php` | XML 读写、id 自增、转义、节点→数组 |
| `includes/validate.php` | 姓名 / 邮箱 / 密码规则（前后端同一套标准） |
| `includes/auth.php` | 会话、登录态、退出、flash 提示 |
| `includes/mailer.php` | 自己实现的 SMTP 客户端（不依赖 PHPMailer） |
| `includes/data.php` | 把 XML 读成 `$upcomingEvents` / `$faqs` 等数组 |

## 3. 数据结构：一个节点 = 一行

`users.xml`

```xml
<users>
  <user>
    <id>1</id>
    <username>Wong Lai Man</username>
    <email>member@gmail.com</email>
    <password_hash>$2y$12$...</password_hash>
    <member_type>Full Member</member_type>
    <created_at>2026-11-27 12:53:44</created_at>
  </user>
</users>
```

`events.xml` 的字段为 id / badge / category / title / date / venue / cpd / fee / image / desc，`id` 就是详情页的 `?id=` 主键。

> 为什么字段用子元素而不是属性：属性不适合长文本（desc），字段一多会难以阅读，且以后要加子结构时无法扩展。

## 4. 校验规则（前后端一致）

| 字段 | 规则 | 前端 | 后端 |
| --- | --- | --- | --- |
| 姓名 | 2–20 字符 | `required minlength maxlength` | `validate_name()` |
| 邮箱 | 合法格式 + 必须是 `@gmail.com` | `type="email" required` | `validate_email()` + `filter_var` |
| 邮箱唯一 | 不得与 users.xml 重复 | —（无法前端判断） | 遍历 XML 比较 |
| 密码 | ≥8 位，含大写/小写/数字，无空格 | `minlength="8"` | `validate_password()` 四条正则 |
| 确认密码 | 与密码一致 | JS/浏览器提示 | 服务端再比一次 |
| 验证码 | 6 位数字、10 分钟内、最多 5 次 | `pattern="[0-9]{6}" maxlength="6"` | `hash_equals` + `expires_at` + `tries` |

## 5. 忘记密码流程

```text
forgot-password.php  step=request
   ├─ 校验邮箱格式 + 是否为 Gmail
   ├─ 查 users.xml：不存在也返回同样的提示（不暴露账号是否存在）
   ├─ 生成 6 位随机码 → 写入 codes.xml（email / code / expires_at / tries=0）
   ├─ send_verification_code() → SMTP 发到该 Gmail
   └─ $_SESSION['reset_email'] 记住流程 → step=verify

step=verify
   ├─ 取该 email 的记录：不存在 / 过期 / 超次数 / 不匹配 → 分别处理
   └─ 匹配 → $_SESSION['reset_verified']=true → step=reset

step=reset
   ├─ 新密码走 validate_password()
   ├─ 更新 users.xml 的 password_hash
   ├─ 删除 codes.xml 中的该条记录
   └─ 跳转登录页
```

## 6. 安全措施对照

| 风险 | 本项目的处理 |
| --- | --- |
| 明文密码 | `password_hash()` / `password_verify()` |
| XSS | 所有输出走 `htmlspecialchars()`；用户输入不进入 `innerHTML` |
| XML 注入 | 写入前 `x_clean()`（`ENT_XML1` 转义 `& < > "`） |
| 会话固定 | 登录成功时 `session_regenerate_id(true)` |
| 暴力猜码 | `tries` 计数 + `expires_at` 过期 + 一次性作废 |
| 账号枚举 | 登录、找回密码都返回统一模糊提示 |

## 7. 让邮件真的发出去（演示前必做）

1. 打开 `includes/config.php`。
2. 填写 `SMTP_USER`（你的 Gmail）与 `SMTP_PASS`（Google 账号的 **应用专用密码**，需先开两步验证）。
3. 把 `MAIL_DRY_RUN` 改成 `false`。
4. 打开 `forget-password.php`，输入自己的 Gmail，查看收件箱。

> 开发阶段 `MAIL_DRY_RUN = true` 时，邮件内容会写到 `storage/logs/mail.log`，方便离线调试验证码。

## 8. 演示脚本（3 分钟版）

1. 注册一个 Gmail 账号 → 故意输错两次密码，展示规则提示。
2. 用正确信息注册成功 → 登录 → 顶部出现「Signed in as …」。
3. 退出 → 忘记密码 → 收信 → 输入验证码 → 设置新密码 → 用新密码登录。
4. 联系页提交留言 → 打开 `data/messages.xml` 展示新记录。
5. 列表页输入关键词 / 选分类 → 结果条数变化 → 打开详情页展示 `?id=` 取数。
