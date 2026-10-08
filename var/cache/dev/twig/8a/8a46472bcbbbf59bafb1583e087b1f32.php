<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* customer/import.html.twig */
class __TwigTemplate_2c069c337adc8f8dcb88c3a03d4d66b1 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "customer/import.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "CSV-Import";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 5
        yield "<div class=\"mb-6 flex items-center justify-between\">
    <h1 class=\"text-2xl font-bold\">Kunden per CSV importieren</h1>
    <a href=\"";
        // line 7
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_index");
        yield "\" class=\"btn btn-secondary\">Zurück</a>
</div>

<div class=\"grid gap-6 lg:grid-cols-2\">
    <div class=\"card\">
        ";
        // line 12
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })()), 'form_start');
        yield "
            ";
        // line 13
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), 'widget');
        yield "
            <button type=\"submit\" class=\"btn btn-primary\">Importieren</button>
        ";
        // line 15
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 15, $this->source); })()), 'form_end', ["render_rest" => false]);
        yield "

        ";
        // line 17
        if ((($tmp = (isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 17, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 18
            yield "            <div class=\"mt-6 rounded-lg bg-slate-50 p-4 text-sm\">
                <div class=\"font-semibold\">Ergebnis</div>
                <div class=\"mt-1\">✅ ";
            // line 20
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 20, $this->source); })()), "created", [], "any", false, false, false, 20), "html", null, true);
            yield " neu · 🔄 ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 20, $this->source); })()), "updated", [], "any", false, false, false, 20), "html", null, true);
            yield " aktualisiert · ⏭ ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 20, $this->source); })()), "skipped", [], "any", false, false, false, 20), "html", null, true);
            yield " übersprungen</div>
                ";
            // line 21
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 21, $this->source); })()), "errors", [], "any", false, false, false, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 22
                yield "                    <ul class=\"mt-3 max-h-64 list-disc space-y-1 overflow-y-auto pl-5 text-red-700\">
                        ";
                // line 23
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 23, $this->source); })()), "errors", [], "any", false, false, false, 23));
                foreach ($context['_seq'] as $context["_key"] => $context["e"]) {
                    yield "<li>";
                    yield (string) $this->escaper->escape($context["e"], "html", null, true);
                    yield "</li>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['e'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 24
                yield "                    </ul>
                ";
            }
            // line 26
            yield "            </div>
        ";
        }
        // line 28
        yield "    </div>

    <div class=\"card text-sm\">
        <div class=\"card-title\">So muss die Datei aussehen</div>
        <ul class=\"list-disc space-y-1.5 pl-5 text-slate-700\">
            <li>Erste Zeile = Spaltenüberschriften. Trennzeichen <code>;</code> oder <code>,</code> (wird erkannt), UTF-8 oder Windows-1252.</li>
            <li>Pflicht ist nur die Spalte <strong>Unternehmen</strong> (auch „Firma“ / „Company“).</li>
            <li>Erkannte Spalten: Unternehmen, Ansprechpartner, E-Mail, Telefon, Website, Straße, PLZ, Ort, Land, Branche, Mitarbeiter, Sitzplätze, Digitalisierungsquote, Beschreibung, Status, Leadbewertung, Quelle, Notizen.</li>
            <li>Leere Leadbewertung wird automatisch berechnet.</li>
            <li>Status: ";
        // line 37
        yield "Neu, Kontaktiert, Geantwortet, Interessiert, Demo vereinbart, Gewonnen, Verloren, Nicht qualifiziert";
        yield ".</li>
            <li>Dubletten werden über E-Mail oder Firma + Ort erkannt.</li>
        </ul>
        <a href=\"";
        // line 40
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_import_sample");
        yield "\" class=\"btn btn-secondary mt-4\">⬇ Beispiel-CSV herunterladen</a>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "customer/import.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  172 => 40,  166 => 37,  155 => 28,  151 => 26,  147 => 24,  135 => 23,  132 => 22,  130 => 21,  122 => 20,  118 => 18,  116 => 17,  111 => 15,  106 => 13,  102 => 12,  94 => 7,  90 => 5,  80 => 4,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}CSV-Import{% endblock %}

{% block body %}
<div class=\"mb-6 flex items-center justify-between\">
    <h1 class=\"text-2xl font-bold\">Kunden per CSV importieren</h1>
    <a href=\"{{ path(\x27app_customer_index\x27) }}\" class=\"btn btn-secondary\">Zurück</a>
</div>

<div class=\"grid gap-6 lg:grid-cols-2\">
    <div class=\"card\">
        {{ form_start(form) }}
            {{ form_widget(form) }}
            <button type=\"submit\" class=\"btn btn-primary\">Importieren</button>
        {{ form_end(form, {render_rest: false}) }}

        {% if result %}
            <div class=\"mt-6 rounded-lg bg-slate-50 p-4 text-sm\">
                <div class=\"font-semibold\">Ergebnis</div>
                <div class=\"mt-1\">✅ {{ result.created }} neu · 🔄 {{ result.updated }} aktualisiert · ⏭ {{ result.skipped }} übersprungen</div>
                {% if result.errors %}
                    <ul class=\"mt-3 max-h-64 list-disc space-y-1 overflow-y-auto pl-5 text-red-700\">
                        {% for e in result.errors %}<li>{{ e }}</li>{% endfor %}
                    </ul>
                {% endif %}
            </div>
        {% endif %}
    </div>

    <div class=\"card text-sm\">
        <div class=\"card-title\">So muss die Datei aussehen</div>
        <ul class=\"list-disc space-y-1.5 pl-5 text-slate-700\">
            <li>Erste Zeile = Spaltenüberschriften. Trennzeichen <code>;</code> oder <code>,</code> (wird erkannt), UTF-8 oder Windows-1252.</li>
            <li>Pflicht ist nur die Spalte <strong>Unternehmen</strong> (auch „Firma“ / „Company“).</li>
            <li>Erkannte Spalten: Unternehmen, Ansprechpartner, E-Mail, Telefon, Website, Straße, PLZ, Ort, Land, Branche, Mitarbeiter, Sitzplätze, Digitalisierungsquote, Beschreibung, Status, Leadbewertung, Quelle, Notizen.</li>
            <li>Leere Leadbewertung wird automatisch berechnet.</li>
            <li>Status: {{ \x27Neu, Kontaktiert, Geantwortet, Interessiert, Demo vereinbart, Gewonnen, Verloren, Nicht qualifiziert\x27 }}.</li>
            <li>Dubletten werden über E-Mail oder Firma + Ort erkannt.</li>
        </ul>
        <a href=\"{{ path(\x27app_customer_import_sample\x27) }}\" class=\"btn btn-secondary mt-4\">⬇ Beispiel-CSV herunterladen</a>
    </div>
</div>
{% endblock %}
", "customer/import.html.twig", "/home/jens/projects/Leadpilot/templates/customer/import.html.twig");
    }
}
