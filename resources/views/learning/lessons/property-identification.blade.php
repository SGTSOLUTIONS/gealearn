<?php
// Topic 13.11: Property Identification
$topic_13_11 = <<<'HTML'
<p>Property identification assigns a unique, permanent ID to every parcel to unambiguously link spatial maps with tax rolls and legal records. A robust ID remains stable even when ownership or boundaries change.</p>

<h3>Learning goals</h3>
<ul>
    <li>Design a property ID</li>
    <li>Keep IDs unique</li>
    <li>Handle splits</li>
</ul>



<h3>Ways to find a property</h3>
<p>The ID is the key, and other details help people locate the property.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Property ID</div>
        <div class="gx-body">
            <p>Unique and permanent.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Address</div>
        <div class="gx-body">
            <p>Door number and street.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">GPS location</div>
        <div class="gx-body">
            <p>Position on the map.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">QR plate</div>
        <div class="gx-body">
            <p>Links the site to the record.</p>
        </div>
    </div>
</div>
<h3>Building a property ID</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Take the ward number: 12
2. Take the block number: 03
3. Take the sequence number: 0045
4. Join them as 12-03-0045
5. Never reuse the ID</code></pre>
</div>
<h3>Rules for IDs</h3>
<p>A good ID stays the same even when other details change.</p>
<ul>
    <li>Do not base the ID on the owner's name.</li>
    <li>After a split, issue new IDs and keep the old one in history.</li>
</ul>

<h3>Addresses, geocoding and national IDs</h3>
<ul>
    <li><strong>Address systems</strong> – standard street names and numbering that help locate properties. Consistent addresses help with service delivery, tax notices and emergency response.</li>
    <li><strong>Geocoding</strong> – converting a written address into map coordinates. Results should be checked, because incomplete addresses can be placed wrongly.</li>
    <li><strong>National parcel identifiers</strong> – for example ULPIN (Bhu-Aadhaar) in India. A common identifier helps to connect records held by different departments.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Never reuse a retired ID.</p>
</div>
HTML;
echo $topic_13_11;
?>