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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Stakeholders</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Users, managers, field staff &amp; IT</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Must</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Search parcel by ID, map layers, login</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Should &amp; Could</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PDF reports, import tool, mobile app</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Sign-Off</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Write it down, then sign off</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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