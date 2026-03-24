<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop: Formvalidatie met PHP</title>
    <style>
        /* ── Reset & base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 16px;
            line-height: 1.7;
            background: #f4f6f9;
            color: #2c3e50;
        }

        /* ── Page header ── */
        header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: #fff;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        header h1 {
            font-size: 2rem;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
        }

        header p {
            opacity: 0.85;
            font-size: 1rem;
        }

        /* ── Layout ── */
        main {
            max-width: 900px;
            margin: 2.5rem auto;
            padding: 0 1.5rem 4rem;
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }

        /* ── Section cards ── */
        section {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 2rem 2.2rem;
        }

        section h2 {
            font-size: 1.35rem;
            color: #2c3e50;
            border-left: 4px solid #3498db;
            padding-left: 0.75rem;
            margin-bottom: 1.2rem;
        }

        section h3 {
            font-size: 1.05rem;
            color: #34495e;
            margin: 1.4rem 0 0.5rem;
        }

        p { margin-bottom: 0.8rem; }

        /* ── Labels & badges ── */
        .badge {
            display: inline-block;
            background: #3498db;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            margin-bottom: 1rem;
        }

        .badge.groen  { background: #27ae60; }
        .badge.oranje { background: #e67e22; }

        /* ── Code blocks ── */
        pre {
            background: #1e2a38;
            color: #abb2bf;
            border-radius: 8px;
            padding: 1.4rem 1.6rem;
            overflow-x: auto;
            font-family: 'Cascadia Code', 'Fira Code', 'Consolas', monospace;
            font-size: 0.88rem;
            line-height: 1.65;
            margin: 0.8rem 0;
            border-left: 4px solid #3498db;
        }

        /* Syntax highlight kleuren (handmatig via spans) */
        .kw  { color: #c678dd; }   /* keyword (if, function, …) */
        .fn  { color: #61afef; }   /* function naam */
        .str { color: #98c379; }   /* string */
        .var { color: #e06c75; }   /* variabele */
        .cmt { color: #7f848e; font-style: italic; } /* comment */
        .php { color: #e5c07b; }   /* PHP tag */
        .num { color: #d19a66; }   /* getal / operator */

        /* ── Inline code ── */
        code {
            background: #eaf1fb;
            color: #2471a3;
            border-radius: 4px;
            padding: 0.1em 0.4em;
            font-family: 'Cascadia Code', 'Fira Code', 'Consolas', monospace;
            font-size: 0.9em;
        }

        /* ── Resultaat live demo ── */
        .live-demo {
            background: #f0f8ff;
            border: 2px dashed #3498db;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .live-demo label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.25rem;
            margin-top: 0.8rem;
        }

        .live-demo label:first-child { margin-top: 0; }

        .live-demo input[type="text"],
        .live-demo input[type="email"],
        .live-demo textarea,
        .live-demo select {
            width: 100%;
            padding: 0.55rem 0.8rem;
            border: 1px solid #bdc3c7;
            border-radius: 6px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .live-demo input:focus,
        .live-demo textarea:focus,
        .live-demo select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.15);
        }

        .live-demo button[type="submit"] {
            margin-top: 1.2rem;
            padding: 0.65rem 1.8rem;
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        .live-demo button[type="submit"]:hover { background: #217dbb; }

        .error   { color: #e74c3c; font-size: 0.85rem; margin-top: 0.2rem; }
        .success { color: #27ae60; font-weight: 600; margin-bottom: 1rem; }

        /* ── Info box ── */
        .info-box {
            background: #eaf6fb;
            border-left: 4px solid #3498db;
            border-radius: 6px;
            padding: 0.9rem 1.1rem;
            margin: 1rem 0;
            font-size: 0.95rem;
        }

        .info-box.tip  { background: #eafaf1; border-color: #27ae60; }
        .info-box.let  { background: #fef9e7; border-color: #f39c12; }

        .info-box strong { display: block; margin-bottom: 0.3rem; }

        /* ── Stappenlijst ── */
        ol.stappen {
            padding-left: 1.4rem;
        }

        ol.stappen li {
            margin-bottom: 0.6rem;
        }

        /* ── Opdracht checklist ── */
        ul.checklist {
            list-style: none;
            padding: 0;
        }

        ul.checklist li {
            padding: 0.5rem 0 0.5rem 2rem;
            position: relative;
            border-bottom: 1px solid #ecf0f1;
        }

        ul.checklist li:last-child { border-bottom: none; }

        ul.checklist li::before {
            content: '☐';
            position: absolute;
            left: 0;
            color: #3498db;
            font-size: 1.1rem;
        }

        /* ── Footer ── */
        footer {
            text-align: center;
            font-size: 0.82rem;
            color: #95a5a6;
            padding-bottom: 2rem;
        }
    </style>
</head>
<body>

<header>
    <h1>Workshop: Formvalidatie met PHP</h1>
    <p>Leer hoe je gebruikersinvoer controleert en beveiligt aan de serverzijde</p>
</header>

<main>

    <!-- ══════════════════════════════════════════
         SECTIE 1 — Theorie
    ══════════════════════════════════════════ -->
    <section>
        <span class="badge">Theorie</span>
        <h2>Waarom formvalidatie?</h2>

        <p>
            Wanneer een gebruiker een formulier invult, wil je als ontwikkelaar zeker weten dat
            de gegevens <strong>correct en veilig</strong> zijn voordat je er iets mee doet
            (opslaan in een database, versturen als e-mail, enz.).
        </p>

        <p>Er zijn twee soorten validatie:</p>

        <ul style="padding-left:1.4rem; margin-bottom:0.8rem;">
            <li><strong>Client-side</strong> – in de browser, met HTML-attributen of JavaScript. Snel, maar makkelijk te omzeilen.</li>
            <li><strong>Server-side</strong> – in PHP op de server. Altijd noodzakelijk, de gebruiker kan dit niet omzeilen.</li>
        </ul>

        <div class="info-box let">
            <strong>⚠️ Let op</strong>
            Vertrouw nooit alleen op client-side validatie. Kwaadwillende gebruikers kunnen
            deze eenvoudig uitschakelen. Valideer altijd ook in PHP!
        </div>

        <h3>Drie stappen bij validatie</h3>
        <ol class="stappen">
            <li><strong>Opschonen</strong> – verwijder overbodige spaties en gevaarlijke tekens.</li>
            <li><strong>Controleren</strong> – is het veld ingevuld? Heeft het de juiste indeling?</li>
            <li><strong>Foutmeldingen tonen</strong> – laat de gebruiker precies weten wat er mis is.</li>
        </ol>
    </section>


    <!-- ══════════════════════════════════════════
         SECTIE 2 — Demo
    ══════════════════════════════════════════ -->
    <section>
        <span class="badge groen">Demo</span>
        <h2>Korte demo: verplichte velden controleren</h2>

        <p>
            We bouwen een eenvoudig contactformulier dat zichzelf verstuurt (action is
            <code>$_SERVER["PHP_SELF"]</code>). Aan de bovenkant van het bestand staat de
            PHP-logica; de HTML staat eronder.
        </p>

        <h3>Stap 1 – PHP-logica bovenaan het bestand</h3>
        <pre><span class="php">&lt;?php</span>
<span class="cmt">// Foutmeldingen en formuliervelden beginnen leeg</span>
<span class="var">$naamFout</span>  = <span class="str">""</span>;
<span class="var">$emailFout</span> = <span class="str">""</span>;
<span class="var">$naam</span>      = <span class="str">""</span>;
<span class="var">$email</span>     = <span class="str">""</span>;

<span class="cmt">// Is het formulier verstuurd?</span>
<span class="kw">if</span> (<span class="var">$_SERVER</span>[<span class="str">"REQUEST_METHOD"</span>] == <span class="str">"POST"</span>) {

    <span class="cmt">// Naam controleren</span>
    <span class="kw">if</span> (<span class="fn">empty</span>(<span class="var">$_POST</span>[<span class="str">"naam"</span>])) {
        <span class="var">$naamFout</span> = <span class="str">"Vul je naam in."</span>;
    } <span class="kw">else</span> {
        <span class="var">$naam</span> = <span class="fn">opschonen</span>(<span class="var">$_POST</span>[<span class="str">"naam"</span>]);
    }

    <span class="cmt">// E-mail controleren</span>
    <span class="kw">if</span> (<span class="fn">empty</span>(<span class="var">$_POST</span>[<span class="str">"email"</span>])) {
        <span class="var">$emailFout</span> = <span class="str">"Vul je e-mailadres in."</span>;
    } <span class="kw">else</span> {
        <span class="var">$email</span> = <span class="fn">opschonen</span>(<span class="var">$_POST</span>[<span class="str">"email"</span>]);
        <span class="kw">if</span> (!<span class="fn">filter_var</span>(<span class="var">$email</span>, <span class="num">FILTER_VALIDATE_EMAIL</span>)) {
            <span class="var">$emailFout</span> = <span class="str">"Geen geldig e-mailadres."</span>;
        }
    }
}

<span class="cmt">// Hulpfunctie: invoer opschonen</span>
<span class="kw">function</span> <span class="fn">opschonen</span>(<span class="var">$data</span>) {
    <span class="var">$data</span> = <span class="fn">trim</span>(<span class="var">$data</span>);          <span class="cmt">// spaties voor/achter verwijderen</span>
    <span class="var">$data</span> = <span class="fn">stripslashes</span>(<span class="var">$data</span>);   <span class="cmt">// backslashes verwijderen</span>
    <span class="var">$data</span> = <span class="fn">htmlspecialchars</span>(<span class="var">$data</span>); <span class="cmt">// HTML-tekens omzetten (XSS-preventie)</span>
    <span class="kw">return</span> <span class="var">$data</span>;
}
<span class="php">?&gt;</span></pre>

        <div class="info-box">
            <strong>💡 Wat doet <code>opschonen()</code>?</strong>
            <code>trim()</code> verwijdert witruimte, <code>stripslashes()</code> verwijdert
            backslashes en <code>htmlspecialchars()</code> zet tekens zoals
            <code>&lt;</code> en <code>&gt;</code> om naar HTML-entiteiten. Zo voorkom je
            cross-site scripting (XSS).
        </div>

        <h3>Stap 2 – HTML-formulier</h3>
        <pre><span class="php">&lt;form</span> method=<span class="str">"post"</span> action=<span class="str">"&lt;?= htmlspecialchars($_SERVER['PHP_SELF']) ?&gt;"</span><span class="php">&gt;</span>

    <span class="php">&lt;label&gt;</span>Naam:<span class="php">&lt;/label&gt;</span>
    <span class="php">&lt;input</span> type=<span class="str">"text"</span> name=<span class="str">"naam"</span>
           value=<span class="str">"&lt;?= $naam ?&gt;"</span><span class="php">&gt;</span>
    <span class="php">&lt;span</span> class=<span class="str">"error"</span><span class="php">&gt;&lt;?= $naamFout ?&gt;&lt;/span&gt;</span>

    <span class="php">&lt;label&gt;</span>E-mail:<span class="php">&lt;/label&gt;</span>
    <span class="php">&lt;input</span> type=<span class="str">"text"</span> name=<span class="str">"email"</span>
           value=<span class="str">"&lt;?= $email ?&gt;"</span><span class="php">&gt;</span>
    <span class="php">&lt;span</span> class=<span class="str">"error"</span><span class="php">&gt;&lt;?= $emailFout ?&gt;&lt;/span&gt;</span>

    <span class="php">&lt;button</span> type=<span class="str">"submit"</span><span class="php">&gt;</span>Versturen<span class="php">&lt;/button&gt;</span>

<span class="php">&lt;/form&gt;</span></pre>

        <div class="info-box tip">
            <strong>✅ Tip – waarde bewaren</strong>
            Door <code>value="&lt;?= $naam ?&gt;"</code> te gebruiken blijft wat de gebruiker heeft
            ingetypt staan na een mislukte verzending. Zo hoeft hij het formulier niet helemaal
            opnieuw in te vullen.
        </div>

        <h3>Uitkomst: live voorbeeld</h3>
        <p>Hieronder zie je hoe het formulier werkt. Probeer het te versturen zonder iets in te vullen.</p>

        <?php
        /* ─── Live demo ─────────────────────────────── */
        $d_naamFout  = "";
        $d_emailFout = "";
        $d_naam      = "";
        $d_email     = "";
        $d_succes    = false;

        function opschonen_demo($data) {
            return htmlspecialchars(stripslashes(trim($data)));
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["demo_submit"])) {
            if (empty($_POST["d_naam"])) {
                $d_naamFout = "Vul je naam in.";
            } else {
                $d_naam = opschonen_demo($_POST["d_naam"]);
            }

            if (empty($_POST["d_email"])) {
                $d_emailFout = "Vul je e-mailadres in.";
            } else {
                $d_email = opschonen_demo($_POST["d_email"]);
                if (!filter_var($d_email, FILTER_VALIDATE_EMAIL)) {
                    $d_emailFout = "Geen geldig e-mailadres.";
                }
            }

            if ($d_naamFout === "" && $d_emailFout === "") {
                $d_succes = true;
            }
        }
        ?>

        <div class="live-demo">
            <?php if ($d_succes): ?>
                <p class="success">✅ Formulier succesvol verstuurd! Hallo, <?= $d_naam ?> (<?= $d_email ?>).</p>
            <?php endif; ?>

            <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>#demo">
                <label>Naam:</label>
                <input type="text" name="d_naam" value="<?= $d_naam ?>">
                <?php if ($d_naamFout): ?><p class="error">⚠ <?= $d_naamFout ?></p><?php endif; ?>

                <label>E-mail:</label>
                <input type="text" name="d_email" value="<?= $d_email ?>">
                <?php if ($d_emailFout): ?><p class="error">⚠ <?= $d_emailFout ?></p><?php endif; ?>

                <button type="submit" name="demo_submit">Versturen</button>
            </form>
        </div>
    </section>


    <!-- ══════════════════════════════════════════
         SECTIE 3 — Uitleg functies
    ══════════════════════════════════════════ -->
    <section>
        <span class="badge oranje">Uitleg</span>
        <h2>Handige PHP-functies voor validatie</h2>

        <table style="width:100%; border-collapse:collapse; font-size:0.93rem;">
            <thead>
                <tr style="background:#3498db; color:#fff; text-align:left;">
                    <th style="padding:0.6rem 0.8rem; border-radius:6px 0 0 0;">Functie</th>
                    <th style="padding:0.6rem 0.8rem;">Wat doet het?</th>
                    <th style="padding:0.6rem 0.8rem; border-radius:0 6px 0 0;">Voorbeeld</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rijen = [
                    ["empty(\$var)", "Geeft true als de variabele leeg of niet ingesteld is", "empty(\"\") → true"],
                    ["trim(\$str)", "Verwijdert spaties aan begin en einde", "trim(\"  hoi  \") → \"hoi\""],
                    ["htmlspecialchars(\$str)", "Zet HTML-tekens om; voorkomt XSS", "htmlspecialchars(\"<b>\") → \"&amp;lt;b&amp;gt;\""],
                    ["filter_var(\$var, FILTER)", "Valideert of filtert een waarde", "filter_var(\"a@b.nl\", FILTER_VALIDATE_EMAIL)"],
                    ["strlen(\$str)", "Geeft het aantal tekens terug", "strlen(\"hallo\") → 5"],
                    ["preg_match(\$patroon, \$str)", "Controleert of een string overeenkomt met een patroon", "preg_match('/^[A-Za-z]+\$/', \"abc\")"],
                ];
                foreach ($rijen as $i => [$fn, $omschrijving, $voorbeeld]):
                    $bg = $i % 2 === 0 ? "#f8fafc" : "#fff";
                ?>
                <tr style="background:<?= $bg ?>; border-bottom:1px solid #ecf0f1;">
                    <td style="padding:0.55rem 0.8rem;"><code><?= $fn ?></code></td>
                    <td style="padding:0.55rem 0.8rem;"><?= $omschrijving ?></td>
                    <td style="padding:0.55rem 0.8rem; font-family:'Cascadia Code','Consolas',monospace; font-size:0.82rem; color:#555;"><?= htmlspecialchars($voorbeeld) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>


    <!-- ══════════════════════════════════════════
         SECTIE 4 — Opdracht
    ══════════════════════════════════════════ -->
    <section>
        <span class="badge oranje">Opdracht</span>
        <h2>Opdracht: registratieformulier met validatie</h2>

        <p>
            Maak een nieuw PHP-bestand <code>registratie.php</code> in dezelfde map.
            Gebruik de kennis van deze workshop om een registratieformulier te bouwen
            met de onderstaande eisen.
        </p>

        <h3>Vereiste velden en validatieregels</h3>
        <ul class="checklist">
            <li><strong>Voornaam</strong> – verplicht, mag alleen letters bevatten (gebruik <code>preg_match</code>).</li>
            <li><strong>Achternaam</strong> – verplicht, mag alleen letters en spaties bevatten.</li>
            <li><strong>E-mailadres</strong> – verplicht én geldig formaat (gebruik <code>FILTER_VALIDATE_EMAIL</code>).</li>
            <li><strong>Wachtwoord</strong> – verplicht, minimaal 8 tekens lang (gebruik <code>strlen</code>).</li>
            <li><strong>Geboortejaar</strong> – verplicht, moet een getal zijn tussen 1900 en <?= date('Y') - 10 ?> (gebruik <code>filter_var</code> met <code>FILTER_VALIDATE_INT</code>).</li>
        </ul>

        <h3>Functionele eisen</h3>
        <ul class="checklist">
            <li>Het formulier verstuurt naar zichzelf (<code>$_SERVER["PHP_SELF"]</code>).</li>
            <li>Alle ingevulde waarden blijven staan na een mislukte verzending (sticky form).</li>
            <li>Elke fout wordt direct naast het bijbehorende veld getoond in rode tekst.</li>
            <li>Alle invoer wordt opgeschoond met de <code>opschonen()</code>-functie uit de demo.</li>
            <li>Bij een <em>succesvolle</em> verzending verschijnt er een groene melding bovenaan het formulier.</li>
        </ul>

        <h3>Uitbreidingsopdrachten (voor als je klaar bent)</h3>
        <ul class="checklist">
            <li>Voeg een <strong>dropdown</strong> toe voor de studie-richting. Valideer dat er een keuze is gemaakt (niet de standaard "Kies een optie").</li>
            <li>Voeg een <strong>checkbox</strong> toe "Ik ga akkoord met de voorwaarden". Geef een foutmelding als deze niet is aangevinkt.</li>
            <li>Sla de gegevens (zonder wachtwoord) op in een <strong>sessie</strong> en toon ze op een aparte bevestigingspagina.</li>
        </ul>

        <div class="info-box tip">
            <strong>✅ Tip – begin klein</strong>
            Maak eerst het HTML-formulier zonder validatie. Voeg daarna stap voor stap de
            PHP-validatie per veld toe en test tussendoor in de browser.
        </div>

        <div class="info-box let">
            <strong>⚠️ Reminder – volgorde in het bestand</strong>
            Zet de PHP-logica altijd <em>bovenaan</em> het bestand, vóór de
            <code>&lt;!DOCTYPE html&gt;</code>. Zo kan PHP headers en variabelen instellen
            voordat de HTML wordt verzonden.
        </div>
    </section>

</main>

<footer>
    <p>Workshop Formvalidatie met PHP &mdash; KW1C &mdash; <?= date('Y') ?></p>
</footer>

</body>
</html>
