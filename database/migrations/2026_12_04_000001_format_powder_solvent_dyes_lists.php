<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $html = <<<'HTML'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of Solvent dyes. SD International offers Solvent dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Solvent dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Powder Solvent Dyes Supplier</h2>
<p>Powder Solvent dyes are soluble in organic solvents and are regularly used as a solution for organic solvents. Solvent dyes particularly come in red, blue, yellow, and green colours. Red and yellow solvent dyes are generally azo dyes, whereas the green and blue solvent dyes generally belong to anthraquinone dyes.</p>
<h3>Properties of Powder Solvent Dyes</h3>
<ul>
<li>Powder Solvent Dyes are little polar or bipolar in nature and insoluble in water.</li>
<li>They form a colloidal solution and do not undergo ionization.</li>
<li>Powder Solvent Dyes are soluble in nonpolar solutions including in aromatic hydrocarbons, fats, alcohols, waxes, oils, etc.</li>
<li>Powder Solvent dyes enhance colour with good consistency and have almost better lightfastness than other dyes and quality with their solid capacity of dissolving in organic solvents due to granular redisposition.</li>
</ul>
<h4>Applications of Powder Solvent Dyes</h4>
<ul>
<li>Powder Solvent dyes are extensively used for printing for marking inks, inkjet inks, gold imitation of metalized polyester films, and glass coloration.</li>
<li>Used in the pyrotechnics industry for signalling smoke, and in the media industry for magazines and newspapers.</li>
<li>Powder Solvent dyes are used to produce stains that identify with numerous cell structure components.</li>
<li>Powder Solvent dyes are extensively used in the Plastic Industry, Medical Research / Diagnostics used for nylon, polyester, PMMA, PETP, colour acetates, acrylics, PVC, polystyrene, and styrene monomers.</li>
<li>Solvent dyes are extensively used for Fibers, Filaments, Wood Stains, Metalized Polyester Films, Food Industry, Hydrocarbon Fuels, and Waxes.</li>
</ul>
HTML;

        DB::table('categories')
            ->where('slug', 'powder-solvent-dyes')
            ->update([
                'description' => $html,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Reverted by syncing previous content if needed
    }
};
