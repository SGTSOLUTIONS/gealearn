<?php
// Topic 14.9: Authentication and Authorization
$topic_14_9 = <<<'HTML'
<p>
    Authentication proves who the user is; authorization decides what that user may do.
    Check a username and password on the server. Store only salted password hashes, never plain text.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Verify user identity securely with salted password hashes</li>
    <li>Maintain authenticated sessions or tokens across requests</li>
    <li>Enforce role-based permissions on the server</li>
</ul>

<h3>Visual Guide: Who Are You, and What May You Do?</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Login</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Username &amp; password check</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Session / Token</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Proves identity on each request</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Role Check</div>
        <div style="padding: 6px; background: #fff; flex: 1;">viewer, editor, or admin</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Access Result</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Allow action or return 401 / 403</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Login &rarr; Token &rarr; Role &rarr; Access
</div>

<h3>Session & Transport Security</h3>
<ul>
    <li><strong>Session or token:</strong> Issue a session cookie or token upon login so the user's identity is proven on every subsequent request.</li>
    <li><strong>Authorization:</strong> Assign roles such as <code>viewer</code>, <code>editor</code> and <code>admin</code>, and check permissions on the server for every request.</li>
    <li><strong>Transport security:</strong> Always use HTTPS to protect credentials and tokens in transit, and consider two-factor login for admin accounts.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> 401 means not logged in; 403 means logged in but not allowed.</p>
</div>
HTML;

echo $topic_14_9;
?>