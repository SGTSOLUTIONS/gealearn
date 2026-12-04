<?php
// Topic 10.19: User Authentication
$topic_10_19 = <<<'HTML'
<p>Authentication proves who the user is, so that private maps and editing tools are only available to the right people.</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain login and sessions</li>
    <li>Hash passwords safely</li>
    <li>Protect pages and APIs</li>
</ul>

<h3>A login handler</h3>
<p>The server looks up the user, checks the password against the stored hash, and starts a session so that later requests can identify the user.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">login.php</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>&lt;?php
session_start();
$hash = get_user_hash($_POST['user']);
if (password_verify($_POST['pass'], $hash)) {
  $_SESSION['user'] = $_POST['user'];
}</code></pre>
</div>

<h3>Login parts</h3>
<p>Authentication has a few moving parts: the login form, the password check and the session that remembers the logged-in user.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Login form</div>
        <div style="padding:15px; text-align:center;">
            <p>Sends user and password.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Hash check</div>
        <div style="padding:15px; text-align:center;">
            <p>password_verify.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Session</div>
        <div style="padding:15px; text-align:center;">
            <p>Remembers the user.</p>
        </div>
    </div>
</div>

<h3>Do it safely</h3>
<ul>
    <li>Never store plain passwords; use password_hash and password_verify.</li>
    <li>Check the session at the top of every protected page and API route.</li>
    <li>Use HTTPS and set the cookie flags HttpOnly and Secure.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Return a generic "login failed" message; never reveal whether the username exists.</p>
</div>
HTML;
echo $topic_10_19;
?>