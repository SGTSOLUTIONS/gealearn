<?php
// Topic 14.7: Frontend Map Development
$topic_14_7 = <<<'HTML'
<p>
    Frontend map development builds the pages people actually use: the map, layer controls, search and forms.
    Use Leaflet or OpenLayers for 2D web maps, or CesiumJS for 3D globes and scenes.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Select a web mapping library for 2D or 3D interfaces</li>
    <li>Implement layer toggles, search filters and feature popups</li>
    <li>Ensure responsive layout and clear user feedback</li>
</ul>

<h3>Visual Guide: Anatomy of a Web Map Page</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Layer Panel</div>
        <div class="gx-body">Toggle Parcels, Buildings, Roads, Wards</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Search &amp; Filter</div>
        <div class="gx-body">Find parcel by ID, owner or ward</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Interactive Map</div>
        <div class="gx-body">Leaflet / OpenLayers (2D) or CesiumJS (3D)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Popups &amp; Legend</div>
        <div class="gx-body">Display feature details (e.g. P101 &middot; 450 m&sup2;)</div>
    </div>
</div>
<div class="gx-caption">
    Panel &rarr; Search &rarr; Map &rarr; Popups
</div>

<h3>Map library & Popups</h3>
<ul>
    <li><strong>Layer panel:</strong> Provide a layer switcher that lets users toggle Parcels, Buildings, Roads and Wards on and off.</li>
    <li><strong>Search and filter:</strong> Allow users to find a parcel by ID, owner or ward and zoom directly to the matching feature.</li>
    <li><strong>Popups and responsive design:</strong> Popups show the attributes of the clicked feature (such as P101 · 450 m²). Build a responsive layout that works on desktop, tablet and phone, and show a legend with clear loading and error messages.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Test the page with real users early; small layout problems show up fast.</p>
</div>
HTML;

echo $topic_14_7;
?>