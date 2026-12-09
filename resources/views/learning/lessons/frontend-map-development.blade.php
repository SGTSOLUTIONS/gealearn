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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Layer Panel</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Toggle Parcels, Buildings, Roads, Wards</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Search &amp; Filter</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find parcel by ID, owner or ward</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Interactive Map</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Leaflet / OpenLayers (2D) or CesiumJS (3D)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Popups &amp; Legend</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Display feature details (e.g. P101 &middot; 450 m&sup2;)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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