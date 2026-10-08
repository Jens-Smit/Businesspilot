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

/* customer/index.html.twig */
class __TwigTemplate_f079f3b06663c76e272e0cee4a710704 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "customer/index.html.twig"));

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

        yield "Kunden";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 12
        yield "<div class=\"mb-6 flex flex-wrap items-center justify-between gap-3\">
    <h1 class=\"text-2xl font-bold\">Kunden <span class=\"text-base font-normal text-slate-400\">(";
        // line 13
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["customers"]) || array_key_exists("customers", $context) ? $context["customers"] : (function () { throw new RuntimeError('Variable "customers" does not exist.', 13, $this->source); })())), "html", null, true);
        yield ")</span></h1>
    <div class=\"flex gap-2\">
        <a href=\"";
        // line 15
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_import");
        yield "\" class=\"btn btn-secondary\">⬆ CSV-Import</a>
        <a href=\"";
        // line 16
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_new");
        yield "\" class=\"btn btn-primary\">+ Neuer Kunde</a>
    </div>
</div>

<form method=\"get\" class=\"card mb-4 flex flex-wrap items-end gap-3 !p-4\">
    <div class=\"min-w-48 flex-1\">
        <label class=\"mb-1 block text-xs font-medium text-slate-500\">Suche</label>
        <input type=\"search\" name=\"q\" value=\"";
        // line 23
        yield (string) $this->escaper->escape((isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 23, $this->source); })()), "html", null, true);
        yield "\" placeholder=\"Firma, Person, Ort, E-Mail, Branche …\"
               class=\"w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500\">
    </div>
    <div>
        <label class=\"mb-1 block text-xs font-medium text-slate-500\">Status</label>
        <select name=\"status\" class=\"rounded-lg border border-slate-300 px-3 py-2 text-sm\">
            <option value=\"\">Alle</option>
            ";
        // line 30
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["statuses"]) || array_key_exists("statuses", $context) ? $context["statuses"] : (function () { throw new RuntimeError('Variable "statuses" does not exist.', 30, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["s"]) {
            yield "<option value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "value", [], "any", false, false, false, 30), "html", null, true);
            yield "\" ";
            yield (string) ((((isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 30, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["s"], "value", [], "any", false, false, false, 30))) ? ("selected") : (""));
            yield ">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "label", [], "any", false, false, false, 30), "html", null, true);
            yield "</option>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['s'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 31
        yield "        </select>
    </div>
    <button class=\"btn btn-secondary\">Filtern</button>
    ";
        // line 34
        if (((($tmp = (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 34, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) || (($tmp = (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 34, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            yield "<a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_index");
            yield "\" class=\"btn btn-secondary\">Zurücksetzen</a>";
        }
        // line 35
        yield "</form>

<div class=\"card overflow-x-auto !p-0\">
    <table class=\"table-base\">
        <thead>
        <tr>
            <th>";
        // line 41
        yield (string) $this->getMacroNamespace()->call("sort", ["Unternehmen", "company", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 41, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 41, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 41, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 41, $this->source); })())], $context, 41, $this->source);
        yield "</th>
            <th>Kontakt</th>
            <th>";
        // line 43
        yield (string) $this->getMacroNamespace()->call("sort", ["Ort", "city", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 43, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 43, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 43, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 43, $this->source); })())], $context, 43, $this->source);
        yield "</th>
            <th class=\"text-right\">";
        // line 44
        yield (string) $this->getMacroNamespace()->call("sort", ["MA", "employeeCount", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 44, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 44, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 44, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 44, $this->source); })())], $context, 44, $this->source);
        yield "</th>
            <th class=\"text-right\">";
        // line 45
        yield (string) $this->getMacroNamespace()->call("sort", ["Plätze", "seats", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 45, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 45, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 45, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 45, $this->source); })())], $context, 45, $this->source);
        yield "</th>
            <th class=\"text-right\">";
        // line 46
        yield (string) $this->getMacroNamespace()->call("sort", ["Digital.", "digitalizationRate", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 46, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 46, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 46, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 46, $this->source); })())], $context, 46, $this->source);
        yield "</th>
            <th class=\"text-right\">";
        // line 47
        yield (string) $this->getMacroNamespace()->call("sort", ["Score", "leadScore", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 47, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 47, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 47, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 47, $this->source); })())], $context, 47, $this->source);
        yield "</th>
            <th>";
        // line 48
        yield (string) $this->getMacroNamespace()->call("sort", ["Status", "status", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 48, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 48, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 48, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 48, $this->source); })())], $context, 48, $this->source);
        yield "</th>
            <th>";
        // line 49
        yield (string) $this->getMacroNamespace()->call("sort", ["Letzter Kontakt", "lastContactedAt", (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 49, $this->source); })()), (isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 49, $this->source); })()), (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 49, $this->source); })()), (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 49, $this->source); })())], $context, 49, $this->source);
        yield "</th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 53
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["customers"]) || array_key_exists("customers", $context) ? $context["customers"] : (function () { throw new RuntimeError('Variable "customers" does not exist.', 53, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
            // line 54
            yield "            <tr>
                <td><a class=\"font-medium text-indigo-700 hover:underline\" href=\"";
            // line 55
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 55)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "company", [], "any", false, false, false, 55), "html", null, true);
            yield "</a>
                    ";
            // line 56
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["c"], "optOut", [], "any", false, false, false, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge ml-1 bg-red-100 text-red-700\">Opt-out</span>";
            }
            yield "</td>
                <td class=\"text-slate-600\">";
            // line 57
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "contactName", [], "any", false, false, false, 57), "html", null, true);
            yield "<div class=\"text-xs text-slate-400\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "contactEmail", [], "any", false, false, false, 57), "html", null, true);
            yield "</div></td>
                <td>";
            // line 58
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "city", [], "any", false, false, false, 58), "html", null, true);
            yield "</td>
                <td class=\"text-right\">";
            // line 59
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["c"], "employeeCount", [], "any", true, true, false, 59) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["c"], "employeeCount", [], "any", false, false, false, 59)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "employeeCount", [], "any", false, false, false, 59), "html", null, true)) : ("–"));
            yield "</td>
                <td class=\"text-right\">";
            // line 60
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["c"], "seats", [], "any", true, true, false, 60) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["c"], "seats", [], "any", false, false, false, 60)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "seats", [], "any", false, false, false, 60), "html", null, true)) : ("–"));
            yield "</td>
                <td class=\"text-right\">";
            // line 61
            yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["c"], "digitalizationRate", [], "any", false, false, false, 61))) ? ($this->escaper->escape((CoreExtension::getAttribute($this->env, $this->source, $context["c"], "digitalizationRate", [], "any", false, false, false, 61) . " %"), "html", null, true)) : ("–"));
            yield "</td>
                <td class=\"text-right\"><span class=\"font-semibold\">";
            // line 62
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "leadScore", [], "any", false, false, false, 62), "html", null, true);
            yield "</span></td>
                <td><span class=\"badge ";
            // line 63
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "status", [], "any", false, false, false, 63), "badge", [], "any", false, false, false, 63), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "status", [], "any", false, false, false, 63), "label", [], "any", false, false, false, 63), "html", null, true);
            yield "</span></td>
                <td class=\"text-slate-500\">";
            // line 64
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["c"], "lastContactedAt", [], "any", false, false, false, 64)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "lastContactedAt", [], "any", false, false, false, 64), "d.m.Y"), "html", null, true)) : ("–"));
            yield "</td>
            </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 66
        if (!$context['_iterated']) {
            // line 67
            yield "            <tr><td colspan=\"9\" class=\"py-10 text-center text-slate-500\">Keine Kunden gefunden. <a class=\"text-indigo-600 underline\" href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_import");
            yield "\">CSV importieren</a> oder <a class=\"text-indigo-600 underline\" href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_new");
            yield "\">Kunden anlegen</a>.</td></tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['c'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 69
        yield "        </tbody>
    </table>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "sort" => new \Twig\TwigMacro("sort", function ($label = null, $field = null, $sort = null, $dir = null, $q = null, $status = null, ...$varargs): string|Markup {
                // line 4
                $macros = $this->macros;
                $context = [
                    "label" => $label,
                    "field" => $field,
                    "sort" => $sort,
                    "dir" => $dir,
                    "q" => $q,
                    "status" => $status,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "sort"));

                    // line 5
                    yield "    ";
                    $context["newDir"] = (((((isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 5, $this->source); })()) == (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 5, $this->source); })())) && ((isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 5, $this->source); })()) == "ASC"))) ? ("DESC") : ("ASC"));
                    // line 6
                    yield "    <a class=\"hover:text-indigo-600\" href=\"";
                    yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_index", ["q" => (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 6, $this->source); })()), "status" => (isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 6, $this->source); })()), "sort" => (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 6, $this->source); })()), "dir" => (isset($context["newDir"]) || array_key_exists("newDir", $context) ? $context["newDir"] : (function () { throw new RuntimeError('Variable "newDir" does not exist.', 6, $this->source); })())]), "html", null, true);
                    yield "\">
        ";
                    // line 7
                    yield (string) $this->escaper->escape((isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 7, $this->source); })()), "html", null, true);
                    if (((isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 7, $this->source); })()) == (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 7, $this->source); })()))) {
                        yield " ";
                        yield (string) ((((isset($context["dir"]) || array_key_exists("dir", $context) ? $context["dir"] : (function () { throw new RuntimeError('Variable "dir" does not exist.', 7, $this->source); })()) == "ASC")) ? ("▲") : ("▼"));
                    }
                    // line 8
                    yield "    </a>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["label" => false, "field" => false, "sort" => false, "dir" => false, "q" => false, "status" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "customer/index.html.twig";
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
        return array (  313 => 8,  307 => 7,  302 => 6,  299 => 5,  281 => 4,  266 => 69,  254 => 67,  252 => 66,  245 => 64,  239 => 63,  235 => 62,  231 => 61,  227 => 60,  223 => 59,  219 => 58,  213 => 57,  207 => 56,  201 => 55,  198 => 54,  193 => 53,  186 => 49,  182 => 48,  178 => 47,  174 => 46,  170 => 45,  166 => 44,  162 => 43,  157 => 41,  149 => 35,  143 => 34,  138 => 31,  122 => 30,  112 => 23,  102 => 16,  98 => 15,  93 => 13,  90 => 12,  80 => 11,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Kunden{% endblock %}

{% macro sort(label, field, sort, dir, q, status) %}
    {% set newDir = (sort == field and dir == \x27ASC\x27) ? \x27DESC\x27 : \x27ASC\x27 %}
    <a class=\"hover:text-indigo-600\" href=\"{{ path(\x27app_customer_index\x27, {q: q, status: status, sort: field, dir: newDir}) }}\">
        {{ label }}{% if sort == field %} {{ dir == \x27ASC\x27 ? \x27▲\x27 : \x27▼\x27 }}{% endif %}
    </a>
{% endmacro %}

{% block body %}
<div class=\"mb-6 flex flex-wrap items-center justify-between gap-3\">
    <h1 class=\"text-2xl font-bold\">Kunden <span class=\"text-base font-normal text-slate-400\">({{ customers|length }})</span></h1>
    <div class=\"flex gap-2\">
        <a href=\"{{ path(\x27app_customer_import\x27) }}\" class=\"btn btn-secondary\">⬆ CSV-Import</a>
        <a href=\"{{ path(\x27app_customer_new\x27) }}\" class=\"btn btn-primary\">+ Neuer Kunde</a>
    </div>
</div>

<form method=\"get\" class=\"card mb-4 flex flex-wrap items-end gap-3 !p-4\">
    <div class=\"min-w-48 flex-1\">
        <label class=\"mb-1 block text-xs font-medium text-slate-500\">Suche</label>
        <input type=\"search\" name=\"q\" value=\"{{ q }}\" placeholder=\"Firma, Person, Ort, E-Mail, Branche …\"
               class=\"w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500\">
    </div>
    <div>
        <label class=\"mb-1 block text-xs font-medium text-slate-500\">Status</label>
        <select name=\"status\" class=\"rounded-lg border border-slate-300 px-3 py-2 text-sm\">
            <option value=\"\">Alle</option>
            {% for s in statuses %}<option value=\"{{ s.value }}\" {{ status == s.value ? \x27selected\x27 }}>{{ s.label }}</option>{% endfor %}
        </select>
    </div>
    <button class=\"btn btn-secondary\">Filtern</button>
    {% if q or status %}<a href=\"{{ path(\x27app_customer_index\x27) }}\" class=\"btn btn-secondary\">Zurücksetzen</a>{% endif %}
</form>

<div class=\"card overflow-x-auto !p-0\">
    <table class=\"table-base\">
        <thead>
        <tr>
            <th>{{ _self.sort(\x27Unternehmen\x27, \x27company\x27, sort, dir, q, status) }}</th>
            <th>Kontakt</th>
            <th>{{ _self.sort(\x27Ort\x27, \x27city\x27, sort, dir, q, status) }}</th>
            <th class=\"text-right\">{{ _self.sort(\x27MA\x27, \x27employeeCount\x27, sort, dir, q, status) }}</th>
            <th class=\"text-right\">{{ _self.sort(\x27Plätze\x27, \x27seats\x27, sort, dir, q, status) }}</th>
            <th class=\"text-right\">{{ _self.sort(\x27Digital.\x27, \x27digitalizationRate\x27, sort, dir, q, status) }}</th>
            <th class=\"text-right\">{{ _self.sort(\x27Score\x27, \x27leadScore\x27, sort, dir, q, status) }}</th>
            <th>{{ _self.sort(\x27Status\x27, \x27status\x27, sort, dir, q, status) }}</th>
            <th>{{ _self.sort(\x27Letzter Kontakt\x27, \x27lastContactedAt\x27, sort, dir, q, status) }}</th>
        </tr>
        </thead>
        <tbody>
        {% for c in customers %}
            <tr>
                <td><a class=\"font-medium text-indigo-700 hover:underline\" href=\"{{ path(\x27app_customer_show\x27, {id: c.id}) }}\">{{ c.company }}</a>
                    {% if c.optOut %}<span class=\"badge ml-1 bg-red-100 text-red-700\">Opt-out</span>{% endif %}</td>
                <td class=\"text-slate-600\">{{ c.contactName }}<div class=\"text-xs text-slate-400\">{{ c.contactEmail }}</div></td>
                <td>{{ c.city }}</td>
                <td class=\"text-right\">{{ c.employeeCount ?? \x27–\x27 }}</td>
                <td class=\"text-right\">{{ c.seats ?? \x27–\x27 }}</td>
                <td class=\"text-right\">{{ c.digitalizationRate is not null ? c.digitalizationRate ~ \x27 %\x27 : \x27–\x27 }}</td>
                <td class=\"text-right\"><span class=\"font-semibold\">{{ c.leadScore }}</span></td>
                <td><span class=\"badge {{ c.status.badge }}\">{{ c.status.label }}</span></td>
                <td class=\"text-slate-500\">{{ c.lastContactedAt ? c.lastContactedAt|date(\x27d.m.Y\x27) : \x27–\x27 }}</td>
            </tr>
        {% else %}
            <tr><td colspan=\"9\" class=\"py-10 text-center text-slate-500\">Keine Kunden gefunden. <a class=\"text-indigo-600 underline\" href=\"{{ path(\x27app_customer_import\x27) }}\">CSV importieren</a> oder <a class=\"text-indigo-600 underline\" href=\"{{ path(\x27app_customer_new\x27) }}\">Kunden anlegen</a>.</td></tr>
        {% endfor %}
        </tbody>
    </table>
</div>
{% endblock %}
", "customer/index.html.twig", "/home/jens/projects/Leadpilot/templates/customer/index.html.twig");
    }
}
