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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 wards</div>
        <div class="gx-body">ward_id (PK), name, geom (1:N parcels)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 parcels</div>
        <div class="gx-body">parcel_id (PK), ward_id (FK), owner_id (FK), area, geom</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 owners</div>
        <div class="gx-body">owner_id (PK), name, phone (1:N parcels)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 tax</div>
        <div class="gx-body">tax_id (PK), parcel_id (FK)</div>
    </div>
</div>
<div class="gx-caption">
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