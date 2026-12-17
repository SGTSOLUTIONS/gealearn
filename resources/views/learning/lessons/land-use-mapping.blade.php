<?php
// Topic 13.12: Land Use Mapping
$topic_13_12 = <<<'HTML'
<p>Land use mapping categorizes land into zones based on how it is utilized, such as residential, commercial, or agricultural. It helps planners and administrators analyze spatial patterns and make informed decisions for sustainable development.</p>

<h3>Learning goals</h3>
<ul>
    <li>Distinguish land use and land cover</li>
    <li>Assign land use codes</li>
    <li>Use zoning maps</li>
</ul>



<h3>Land use and land cover</h3>
<p>These two concepts are related but describe different things about a piece of land.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Land use</div>
        <div class="gx-body">
            <p>What the land is used for.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Land cover</div>
        <div class="gx-body">
            <p>What sits on the surface.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Zoning</div>
        <div class="gx-body">
            <p>Legal rules for allowed use.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Codes</div>
        <div class="gx-body">
            <p>Standard categories for use.</p>
        </div>
    </div>
</div>
<h3>Classifying a parcel</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Review the local zoning rules
2. Inspect the current physical use
3. Select the correct land use code
4. Assign the code to the parcel
5. Review with the planning team</code></pre>
</div>
<h3>Classifying correctly</h3>
<p>A consistent classification system makes the map useful for planning.</p>
<ul>
    <li>Use a standard classification scheme such as a local government list or an international standard.</li>
    <li>Compare land use (what people do) with land cover (what is physically there) to spot mismatches.</li>
    <li>Check the classification with field visits or high-resolution imagery.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Always define your classification categories clearly so different people assign the same code.</p>
</div>
HTML;
echo $topic_13_12;
?>