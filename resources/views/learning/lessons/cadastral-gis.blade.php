<?php
// Topic 13.2: Cadastral GIS
$topic_13_2 = <<<'HTML'
<p>A cadastre is the official record of land parcels. Cadastral GIS stores their boundaries and details as maps and tables, linking spatial features directly to legal property records.</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what a cadastre is</li>
    <li>Name the main layers</li>
    <li>Link a parcel to its record</li>
</ul>



<h3>Main layers</h3>
<p>A cadastre is built from several layers that share one coordinate reference system.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Parcels</div>
        <div class="gx-body">
            <p>The core polygon layer.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Blocks and wards</div>
        <div class="gx-body">
            <p>Areas that group parcels.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Roads and buildings</div>
        <div class="gx-body">
            <p>Features around and on parcels.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Control points</div>
        <div class="gx-body">
            <p>Known survey positions.</p>
        </div>
    </div>
</div>
<h3>Finding one parcel</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Open the parcel layer
2. Search by the parcel ID
3. Select the matching parcel
4. Read its survey number and area
5. Check the linked record</code></pre>
</div>
<h3>Terms to know</h3>
<p>These words are used throughout land records, although local names can differ.</p>
<ul>
    <li>A parcel is one piece of land with a closed boundary.</li>
    <li>A survey number or parcel ID links each map feature to its records.</li>
</ul>

<h3>Origins and standards of cadastres</h3>
<ul>
    <li><strong>History of cadastres</strong> – early land registers were made mainly for collecting land tax. Over time they also came to protect ownership rights and support land transfers.</li>
    <li><strong>Multipurpose cadastre</strong> – one parcel base shared by planning, tax and utility teams. This avoids duplicate mapping and keeps every department working from the same boundaries.</li>
    <li><strong>Land Administration Domain Model</strong> – the ISO 19152 standard for land data. It gives a common model for parties, rights, restrictions and spatial units.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Choose one projected CRS for the whole cadastre and document it.</p>
</div>
HTML;
echo $topic_13_2;
?>