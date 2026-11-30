<p>
    In unsupervised classification the software groups pixels with similar values into clusters, and the analyst then names the clusters.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain clustering</li>
    <li>Name common algorithms</li>
    <li>Know what settings to choose</li>
    <li>Name the clusters afterwards</li>
</ul>

<h3>Visual Guide: Unsupervised Clustering</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 30%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 8px; font-weight: bold;">Unlabelled Pixels</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Raw spectral data with no class labels</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 30%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 8px; font-weight: bold;">Algorithm (K-means)</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Groups similar pixels into clusters</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 30%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 8px; font-weight: bold;">Analyst Names Clusters</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Cluster 1 = water? Cluster 2 = forest?</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; No Samples &rarr; Grouping &rarr; Interpretation &rarr;
</div>

<p>
    The diagram shows how the algorithm finds clusters of similar pixels without any training samples. After clustering, the analyst compares the clusters with the image or reference data, names them, and merges those that share a class.
</p>

<h3>Settings and results</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Algorithms</td><td style="padding:10px;">K-means and ISODATA</td></tr>
        <tr><td style="padding:10px;">Settings</td><td style="padding:10px;">Number of clusters, iterations, convergence threshold</td></tr>
        <tr><td style="padding:10px;">After clustering</td><td style="padding:10px;">Compare with the image, name the clusters and merge those sharing a class</td></tr>
        <tr><td style="padding:10px;">Downside</td><td style="padding:10px;">One class can split into several, or two can merge</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start with more clusters than classes (for example 15 to 20 for 6 classes), then merge them after checking.</p>
</div>