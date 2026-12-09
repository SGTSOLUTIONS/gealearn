<?php
// Topic 14.4: Database Schema Design
$topic_14_4 = <<<'HTML'
<p>
    Schema design defines the tables, columns, keys and relationships that hold the project's data.
    Model how records connect: one ward has many parcels, one owner has many parcels, and one parcel has many tax records.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Model entities such as wards, parcels, owners and tax records</li>
    <li>Link tables using primary keys (PK) and foreign keys (FK)</li>
    <li>Specify geometry types, SRIDs and consistent naming rules</li>
</ul>

<h3>Visual Guide: Entity-Relationship Diagram</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 wards</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ward_id (PK), name, geom (1:N parcels)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 parcels</div>
        <div style="padding: 6px; background: #fff; flex: 1;">parcel_id (PK), ward_id (FK), owner_id (FK), area, geom</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 owners</div>
        <div style="padding: 6px; background: #fff; flex: 1;">owner_id (PK), name, phone (1:N parcels)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 tax</div>
        <div style="padding: 6px; background: #fff; flex: 1;">tax_id (PK), parcel_id (FK)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Wards &rarr; Parcels &rarr; Owners &rarr; Tax
</div>

<h3>Keys and Geometry</h3>
<ul>
    <li><strong>Entities:</strong> Create one table per thing: <code>wards</code>, <code>parcels</code>, <code>owners</code> and <code>tax</code> records.</li>
    <li><strong>Primary and foreign keys:</strong> Define a primary key (PK) as a unique ID in every table, and a foreign key (FK) as a column that points to another table's key.</li>
    <li><strong>Geometry columns:</strong> Geometry columns need a type and an SRID, such as a polygon in EPSG:32644. Use lower case, no spaces, and the same naming style everywhere.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Draw the ER diagram on paper first and review it with the users.</p>
</div>
HTML;

echo $topic_14_4;
?>