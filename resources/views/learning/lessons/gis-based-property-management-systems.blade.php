<?php
// Topic 13.19: GIS-Based Property Management Systems
$topic_13_19 = <<<'HTML'
<p>GIS-based property management systems combine spatial maps with relational databases to track land, buildings, utilities, and ownership. They centralize data to help organizations manage assets, taxes, and maintenance efficiently.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name system components</li>
    <li>Integrate map and database</li>
    <li>Plan user workflows</li>
</ul>



<h3>System components</h3>
<p>A complete property system connects people, data, and software in one workflow.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Database</div>
        <div class="gx-body">
            <p>Stores property records.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Web map</div>
        <div class="gx-body">
            <p>The user interface.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Workflow</div>
        <div class="gx-body">
            <p>How staff update data.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Security</div>
        <div class="gx-body">
            <p>Roles and access control.</p>
        </div>
    </div>
</div>
<h3>Building a property system</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Define the property data model
2. Build the spatial database
3. Create the web map interface
4. Add search and reporting features
5. Train staff and roll out</code></pre>
</div>
<h3>Bringing it together</h3>
<p>A successful system makes complex property data easy to find and use.</p>
<ul>
    <li>Use a unique property ID to link maps, documents, and tax data.</li>
    <li>Ensure the system allows users to easily update a property's status (e.g., sold, subdivided).</li>
    <li>Provide role-based access so citizens can view basic maps while staff can edit data.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Focus on the workflow first; the software should support how the team actually works.</p>
</div>
HTML;
echo $topic_13_19;
?>