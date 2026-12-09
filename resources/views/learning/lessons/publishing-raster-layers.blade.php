<?php
// Topic 11.5: Publishing Raster Layers
$topic_11_5 = <<<'HTML'
<p>
    Rasters such as DEMs and imagery are published through coverage stores; overviews keep them fast.
    Rasters follow the same pattern as vector data, except that they use a coverage store and a coverage layer instead.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare a raster for GeoServer</li>
    <li>Publish a coverage layer</li>
    <li>Style a raster</li>
</ul>

<h3>Visual Guide: Four Steps for a Raster</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">1 Prepare</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tiles + overviews</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Coverage store</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GeoTIFF file</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Publish</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Coverage layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Style</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ColorMap or RGB</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Prepare &rarr; Coverage store &rarr; Publish &rarr; Style
</div>

<h3>Make a COG and publish it</h3>
<p>A Cloud Optimized GeoTIFF is tiled and has overviews inside one file, so it is the best format to upload to GeoServer.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    # 1. Make a Cloud Optimized GeoTIFF<br>
    gdal_translate -of COG dem.tif dem_cog.tif<br><br>
    # 2. Upload and publish with the REST API<br>
    GS=http://localhost:8080/geoserver/rest<br>
    curl -u admin:geoserver -XPUT -H "Content-type: image/tiff" \<br>
    --data-binary @dem_cog.tif \<br>
    $GS/workspaces/city/coveragestores/dem/file.geotiff
</div>

<h3>Raster tips</h3>
<ul>
    <li>Use tiled GeoTIFF or COG; build overviews with gdaladdo; set the NoData value so empty cells show as transparent.</li>
    <li>An ImageMosaic publishes many tiles or dated images together as one layer.</li>
    <li>Style with a RasterSymbolizer: a ColorMap for DEMs, or RGB bands for imagery.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A raster without overviews will be slow at small scales, however fast the server.</p>
</div>
HTML;

echo $topic_11_5;
?>