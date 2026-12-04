<?php
// Topic 10.22: Responsive Web GIS
$topic_10_22 = <<<'HTML'
<p>A responsive web map works well on phones, tablets and desktops, where the screen size and the way the user interacts change.</p>

<h3>Learning goals</h3>
<ul>
    <li>Use media queries</li>
    <li>Adapt the map and controls</li>
    <li>Resize the map after layout changes</li>
</ul>

<h3>A responsive rule</h3>
<p>Media queries apply CSS only on screens of a certain size, so the same page can stack its panels on a phone and place them beside the map on a desktop.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">responsive.css</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>@media (max-width: 600px) {
  #map { height: 60vh; }
  #panel { width: 100%; }
}</code></pre>
</div>

<h3>What changes with size</h3>
<p>On small screens, the map, the panels and the controls all need to shrink or move so that the user can still reach the information.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Layout</div>
        <div style="padding:15px; text-align:center;">
            <p>Stack panels on mobile.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Map size</div>
        <div style="padding:15px; text-align:center;">
            <p>Use vh units, not fixed px.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Touch</div>
        <div style="padding:15px; text-align:center;">
            <p>Bigger buttons for fingers.</p>
        </div>
    </div>
</div>

<h3>After a resize</h3>
<ul>
    <li>Call map.invalidateSize() after the map container changes size; otherwise tiles may draw in the wrong place.</li>
    <li>Test on a real phone, not only in the browser's device emulator.</li>
    <li>Keep controls large enough to tap and avoid hover-only interactions on touch devices.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> If the map looks grey after a panel opens, call invalidateSize() once the panel has finished opening.</p>
</div>
HTML;
echo $topic_10_22;
?>