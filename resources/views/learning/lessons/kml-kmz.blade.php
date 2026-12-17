<p>
    KML is an XML format made for Google Earth. KMZ is the same content compressed together with its images and icons.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain the difference between KML and KMZ</li>
    <li>Know what a Placemark stores</li>
    <li>Know which software opens them</li>
    <li>Export a layer to KML</li>
</ul>

<h3>KML and KMZ compared</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">KML (XML text)</div>
        <div class="gx-body">
            <p>Document, Folder, Placemark with a name, point coordinates and a style.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">KMZ (zipped)</div>
        <div class="gx-body">
            <p>doc.kml plus icons and photos in one zip file.</p>
        </div>
    </div>
</div>

<h3>Opens in</h3>
<ul>
    <li>Google Earth and Google My Maps.</li>
    <li>QGIS and ArcGIS.</li>
</ul>

<h3>Key points</h3>
<ul>
    <li>Always uses WGS 84 latitude and longitude.</li>
    <li>Good for viewing and sharing; weak for analysis because attributes are limited.</li>
    <li>In QGIS: right-click the layer &gt; Export &gt; Save Features As &gt; KML.</li>
</ul>

<div class="tip">
    <p style="margin:0">
        <strong>Practical tip:</strong> Sending a Google Earth map with its pictures? Send a KMZ, not a KML.
    </p>
</div>