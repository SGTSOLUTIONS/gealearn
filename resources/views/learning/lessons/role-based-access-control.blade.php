<?php
// Topic 10.20: Role-Based Access Control
$topic_10_20 = <<<'HTML'
<p>Role-based access control (RBAC) gives each user a role, and each role is allowed to do certain things on the map or data.</p>

<h3>Learning goals</h3>
<ul>
    <li>Define roles and permissions</li>
    <li>Check roles on the server</li>
    <li>Hide controls the user cannot use</li>
</ul>



<h3>Typical roles</h3>
<p>A small set of roles is enough for most web maps, and each role adds a few new abilities.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Viewer</div>
        <div style="padding:15px; text-align:center;">
            <p>Can view the map.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Editor</div>
        <div style="padding:15px; text-align:center;">
            <p>Can add and change features.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Admin</div>
        <div style="padding:15px; text-align:center;">
            <p>Can manage users and data.</p>
        </div>
    </div>
</div>
<h3>Checking a role</h3>
<p>The server looks at the role stored with the session and decides whether the request is allowed before it runs the action.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">auth.php</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>if ($_SESSION['role'] !== 'editor') {
  http_response_code(403);
  exit;
}</code></pre>
</div>

<h3>Rules of thumb</h3>
<ul>
    <li>Check permissions on the server; hiding a button in the browser is not security.</li>
    <li>Return 403 for a forbidden action and 401 when the user is not logged in.</li>
    <li>Keep roles small and simple; add new roles only when the old ones no longer fit.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Log every denied action, because repeated failures often point to a bug or an attack.</p>
</div>
HTML;
echo $topic_10_20;
?>