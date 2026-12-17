<?php
// Topic 14.2: Requirement Analysis
$topic_14_2 = <<<'HTML'
<p>
    Requirement analysis finds out exactly what the users need the system to do.
    Consult users, managers, field staff and IT; ask each group how they interact with spatial records.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Gather input from users, managers, field staff and IT</li>
    <li>Distinguish functional, non-functional and data requirements</li>
    <li>Prioritise needs using Must, Should and Could categories</li>
</ul>

<h3>Visual Guide: From Stakeholders to Requirements</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Stakeholders</div>
        <div class="gx-body">Users, managers, field staff &amp; IT</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Must</div>
        <div class="gx-body">Search parcel by ID, map layers, login</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Should &amp; Could</div>
        <div class="gx-body">PDF reports, import tool, mobile app</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Sign-Off</div>
        <div class="gx-body">Write it down, then sign off</div>
    </div>
</div>
<div class="gx-caption">
    Stakeholders &rarr; Must &rarr; Should/Could &rarr; Sign-Off
</div>

<h3>Functional & Non-functional</h3>
<ul>
    <li><strong>Functional requirements:</strong> Define what the system must do, such as searching a parcel by ID, displaying a map with layers, or supporting login and roles.</li>
    <li><strong>Non-functional and data requirements:</strong> Specify speed, security, number of users and availability, along with which spatial layers exist, their quality, format and owner.</li>
    <li><strong>Priorities:</strong> Label each need Must, Should or Could. Get the requirements written down and signed off before design starts.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Ask users to show how they work today; the real needs appear there.</p>
</div>
HTML;

echo $topic_14_2;
?>