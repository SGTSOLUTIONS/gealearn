<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>GIS Training Studio</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@10.6.1/ol.css">
<link rel="stylesheet" href="{{ asset('css/training.css') }}">
</head><body>
<main id="studio">
<header><strong>GIS Training Studio</strong><button id="fullscreen">Full screen</button></header>
<nav id="tools">
@foreach(['select'=>'Select','Point'=>'Point','LineString'=>'Line','Polygon'=>'Polygon','Rectangle'=>'Rectangle','Circle'=>'Circle','modify'=>'Modify','move'=>'Move','split'=>'Split','merge'=>'Merge polygons','join'=>'Join lines','delete'=>'Delete','undo'=>'Undo','redo'=>'Redo','distance'=>'Measure distance','area'=>'Measure area','finish'=>'Finish drawing','cancel'=>'Cancel','zoom'=>'Zoom all','gps'=>'GPS','clear'=>'Clear all'] as $tool => $label)
<button data-tool="{{ $tool }}">{{ $label }}</button>
@endforeach
<label><input type="checkbox" id="snap" checked> Snap</label><label><input type="checkbox" id="multi"> Multi-select</label>
<select id="basemap"><option value="street">Street</option><option value="satellite">Satellite</option></select>
</nav>
<div id="status" role="status">Choose a tool to begin.</div>
<section id="map"></section>
<section id="attributes"><div class="bar"><strong>Attribute table</strong><button id="toggle">Hide / show</button><button id="addField">Add field</button><button id="removeField">Remove field</button><button id="import">Import</button><button id="geojson">GeoJSON</button><button id="kml">KML</button><button id="csv">CSV</button><input type="file" id="file" accept=".geojson,.json,.kml" hidden></div><div id="tableWrap"><table id="table"></table></div></section>
<footer id="coordinates">EPSG:4326</footer>
</main>
<script src="https://cdn.jsdelivr.net/npm/ol@10.6.1/dist/ol.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsts@2.7.1/dist/jsts.min.js"></script>
<script src="{{ asset('js/training.js') }}"></script>
</body></html>
