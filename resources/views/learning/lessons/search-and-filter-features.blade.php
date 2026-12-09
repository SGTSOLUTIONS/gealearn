<?php
// Topic 10.17: Search and Filter Features
$topic_10_17 = <<<'HTML'
<p>Search and filter let the user narrow a large dataset to the features that matter, without redrawing the whole map.</p>

<h3>Learning goals</h3>
<ul>
    <li>Filter a GeoJSON layer</li>
    <li>Search by a property</li>
    <li>Update the map safely</li>
</ul>



<h3>Search and filter steps</h3>
<p>Every filter follows the same steps: read the input, compare it with each feature, and change what the map shows.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Input</div>
        <div style="padding:15px; text-align:center;">
            <p>The user's search text.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Match</div>
        <div style="padding:15px; text-align:center;">
            <p>Compare with a property.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Update</div>
        <div style="padding:15px; text-align:center;">
            <p>Add or remove features.</p>
        </div>
    </div>
</div>
<h3>Filtering on property</h3>
<p>This example checks each feature's properties and shows only those features that match the search text.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">filter.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>const term = input.value.toLowerCase();
layer.eachLayer(f =&gt; {
  const name = f.feature.properties.name.toLowerCase();
  const show = name.includes(term);
  show ? layer.addLayer(f) : layer.removeLayer(f);
});</code></pre>
</div>

<h3>Doing it well</h3>
<ul>
    <li>Debounce the input so the filter runs after the user stops typing, not on every key.</li>
    <li>Keep a copy of the original data; filtering should not destroy the features you have removed.</li>
    <li>Show the number of matching features so the user knows what happened.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Filter on the client for small datasets, but do it on the server for thousands of features.</p>
</div>
HTML;
echo $topic_10_17;
?>