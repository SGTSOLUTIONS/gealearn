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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Login</div>
        <div class="gx-body">Username &amp; password check</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Session / Token</div>
        <div class="gx-body">Proves identity on each request</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Role Check</div>
        <div class="gx-body">viewer, editor, or admin</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Access Result</div>
        <div class="gx-body">Allow action or return 401 / 403</div>
    </div>
</div>
<div class="gx-caption">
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