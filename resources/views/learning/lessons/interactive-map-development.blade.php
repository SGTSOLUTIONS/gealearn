<?php
// Topic 10.13: Interactive Map Development
$topic_10_13 = <<<'HTML'
<p>Interactive maps react to the user: clicks, hovering, zooming and choosing options.</p>

<h3>Learning goals</h3>
<ul>
    <li>Handle map events</li>
    <li>Read the clicked location</li>
    <li>Show popups</li>
</ul>



<h3>How an interaction works</h3>
<p>Every interaction follows the same pattern: the user acts, the map fires an event, and your handler function then changes the map in response.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">User action</div>
        <div style="padding:15px; text-align:center;">
            <p>Click, hover, zoom.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Event handler</div>
        <div style="padding:15px; text-align:center;">
            <p>Your function runs.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Map updates</div>
        <div style="padding:15px; text-align:center;">
            <p>Marker, popup, new layer.</p>
        </div>
    </div>
</div>

<h3>Reacting to clicks and zoom</h3>
<p>An event handler is a function that runs when something happens on the map, such as a click or the end of a zoom, and it can change what the map shows.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">interact.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>map.on('click', e =&gt; {
  L.marker(e.latlng).addTo(map)
  .bindPopup('Clicked here').openPopup();
});
map.on('zoomend', () =&gt; {
  console.log(map.getZoom());
});</code></pre>
</div>

<h3>Events and controls</h3>
<p>Maps fire many kinds of events, and built-in controls or your own buttons let users change the view, show popups and reach the information they need.</p>
<ul>
    <li>Common events: click, mouseover, zoomend, moveend; the clicked place is e.latlng (Leaflet) or e.coordinate (OpenLayers).</li>
    <li>Move the view with map.flyTo(...) or map.fitBounds(...); show information with popups or tooltips.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Keep interactions simple: one clear action per click.</p>
</div>
HTML;
echo $topic_10_13;
?>