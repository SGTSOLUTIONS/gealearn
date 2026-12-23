<?php
// Topic 16.8: Create a Choropleth Map
$topic_16_8 = <<<'HTML'
<p>A choropleth colours areas by a value, such as population per ward.</p>

<h3>Learning goals</h3>
<ul>
    <li>Pick a numeric field</li>
    <li>Set up graduated colours</li>
    <li>Present the map clearly</li>
</ul>

<h3>Visual Guide: Population per ward in four classes</h3>
<img src="/images/Gemini_Generated_Image_354b4c7369433313.png" alt="Population per ward in four classes">

<h3>Colouring wards by population</h3>
<ol>
    <li>Make sure the polygon layer has a numeric field (population or density).</li>
    <li>Open Layer Styling (F7) and choose Graduated.</li>
    <li>Pick the value field and a colour ramp from light to dark.</li>
    <li>Choose a mode (Natural Breaks or Quantile) and 4 to 6 classes, then click Classify.</li>
    <li>Prefer a density (people per hectare) over a raw count when ward sizes differ.</li>
    <li>Add the map to a Print Layout with a title and legend and export it.</li>
</ol>

<h3>Choropleth settings</h3>
<p>Each setting changes how readers see the pattern.</p>
<ul>
    <li><strong>Value field:</strong> A numeric column such as population.</li>
    <li><strong>Colour ramp:</strong> Light to dark, from low to high.</li>
    <li><strong>Classes:</strong> Usually 4 to 6 groups.</li>
    <li><strong>Mode:</strong> Natural Breaks or Quantile.</li>
</ul>

<h3>Making the map honest and readable</h3>
<p>Good choices keep the map clear and fair to the data.</p>
<ul>
    <li>Raw counts favour large wards, so use a density when ward sizes differ.</li>
    <li>Show a legend and say whether the values are counts or densities.</li>
</ul>

<h3>Class methods and presentation</h3>
<ul>
    <li><strong>Natural Breaks:</strong> It groups similar values together and finds natural gaps. It suits data with clear clusters.</li>
    <li><strong>Quantile:</strong> It puts the same number of features in every class. It is easy to read but can hide big differences.</li>
    <li><strong>Print layout:</strong> Add a title, legend, scale bar and north arrow before exporting. A map without a legend cannot be read.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Use one colour hue for one variable and keep the number of classes small.</p>
</div>
HTML;
echo $topic_16_8;
?>
