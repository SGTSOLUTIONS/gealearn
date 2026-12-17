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



<h3>Login parts</h3>
<p>Authentication has a few moving parts: the login form, the password check and the session that remembers the logged-in user.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Login form</div>
        <div class="gx-body">
            <p>Sends user and password.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Hash check</div>
        <div class="gx-body">
            <p>password_verify.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Session</div>
        <div class="gx-body">
            <p>Remembers the user.</p>
        </div>
    </div>
</div>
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