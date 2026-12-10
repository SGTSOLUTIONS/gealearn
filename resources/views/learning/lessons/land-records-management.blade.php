<?php
// Topic 13.5: Land Records Management
$topic_13_5 = <<<'HTML'
<p>Land records management stores the legal facts about each parcel—such as owner, area, and rights—in relational databases. GIS links these textual records directly to map parcels for visual management.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name record fields</li>
    <li>Join records to parcels</li>
    <li>Keep history and privacy</li>
</ul>



<h3>What a record holds</h3>
<p>A useful record describes the land, the people connected with it and the dates.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Owner</div>
        <div style="padding:15px; text-align:center;">
            <p>Who holds the land.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Area and use</div>
        <div style="padding:15px; text-align:center;">
            <p>Size and purpose.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Encumbrance</div>
        <div style="padding:15px; text-align:center;">
            <p>A claim such as a mortgage.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Dates</div>
        <div style="padding:15px; text-align:center;">
            <p>Valid from and valid to.</p>
        </div>
    </div>
</div>
<h3>Updating an owner</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Find the parcel by its ID
2. Check the transfer documents
3. End the old record with a date
4. Add the new owner record
5. Note who made the change</code></pre>
</div>
<h3>Terms to know</h3>
<p>Names of record processes vary between regions.</p>
<ul>
    <li>Mutation is the official update when ownership changes.</li>
    <li>Limit who can see owner details and log every change.</li>
</ul>

<h3>Digital records and registration</h3>
<ul>
    <li><strong>Digitisation of records</strong> – turning paper registers and deeds into searchable data. Scanning is followed by data entry and careful checking against the original pages.</li>
    <li><strong>Deed and title registration</strong> – recording documents versus recording ownership itself. The first gives evidence of a transaction, while the second records who holds the title.</li>
    <li><strong>Relational databases</strong> – linked tables that avoid storing the same fact many times. Common fields such as the parcel ID connect owners, parcels and tax details.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Keep an audit log: who changed which record, and when.</p>
</div>
HTML;
echo $topic_13_5;
?>