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

/* customer/show.html.twig */
class __TwigTemplate_ef909441004835e2af3e8dd9072e6a0d extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "customer/show.html.twig"));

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

        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 2, $this->source); })()), "company", [], "any", false, false, false, 2), "html", null, true);
        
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
        yield "<div class=\"mb-6 flex flex-wrap items-start justify-between gap-3\">
    <div>
        <h1 class=\"text-2xl font-bold\">";
        // line 7
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 7, $this->source); })()), "company", [], "any", false, false, false, 7), "html", null, true);
        yield "</h1>
        <div class=\"mt-1 flex items-center gap-2\">
            <span class=\"badge ";
        // line 9
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 9, $this->source); })()), "status", [], "any", false, false, false, 9), "badge", [], "any", false, false, false, 9), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 9, $this->source); })()), "status", [], "any", false, false, false, 9), "label", [], "any", false, false, false, 9), "html", null, true);
        yield "</span>
            <span class=\"badge bg-indigo-100 text-indigo-700\">Score ";
        // line 10
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 10, $this->source); })()), "leadScore", [], "any", false, false, false, 10), "html", null, true);
        yield "</span>
            ";
        // line 11
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 11, $this->source); })()), "optOut", [], "any", false, false, false, 11)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<span class=\"badge bg-red-100 text-red-700\">Opt-out</span>";
        }
        // line 12
        yield "        </div>
    </div>
    <div class=\"flex flex-wrap gap-2\">
        <a href=\"";
        // line 15
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 15, $this->source); })()), "id", [], "any", false, false, false, 15)]), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Bearbeiten</a>
        <form method=\"post\" action=\"";
        // line 16
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 16, $this->source); })()), "id", [], "any", false, false, false, 16)]), "html", null, true);
        yield "\" onsubmit=\"return confirm(\x27Kunde und gesamten E-Mail-Verlauf wirklich löschen?\x27)\">
            <input type=\"hidden\" name=\"_token\" value=\"";
        // line 17
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 17, $this->source); })()), "id", [], "any", false, false, false, 17))), "html", null, true);
        yield "\">
            <button class=\"btn btn-danger\">Löschen</button>
        </form>
    </div>
</div>

<div class=\"grid gap-6 lg:grid-cols-3\">
    <div class=\"space-y-6 lg:col-span-2\">
        <div class=\"card\">
            <div class=\"card-title\">Stammdaten</div>
            <dl class=\"grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2\">
                <div><dt class=\"text-slate-500\">Ansprechpartner</dt><dd>";
        // line 28
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 28, $this->source); })()), "contactName", [], "any", false, false, false, 28)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 28, $this->source); })()), "contactName", [], "any", false, false, false, 28), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">E-Mail</dt><dd>";
        // line 29
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 29, $this->source); })()), "contactEmail", [], "any", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 29, $this->source); })()), "contactEmail", [], "any", false, false, false, 29), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Telefon</dt><dd>";
        // line 30
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 30, $this->source); })()), "phone", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 30, $this->source); })()), "phone", [], "any", false, false, false, 30), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Website</dt><dd>";
        // line 31
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 31, $this->source); })()), "website", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<a class=\"text-indigo-600 hover:underline\" href=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 31, $this->source); })()), "website", [], "any", false, false, false, 31), "html", null, true);
            yield "\" target=\"_blank\" rel=\"noopener noreferrer\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 31, $this->source); })()), "website", [], "any", false, false, false, 31), "html", null, true);
            yield "</a>";
        } else {
            yield "–";
        }
        yield "</dd></div>
                <div class=\"sm:col-span-2\"><dt class=\"text-slate-500\">Adresse</dt><dd>";
        // line 32
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 32, $this->source); })()), "fullAddress", [], "any", false, false, false, 32)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 32, $this->source); })()), "fullAddress", [], "any", false, false, false, 32), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Branche</dt><dd>";
        // line 33
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 33, $this->source); })()), "industry", [], "any", false, false, false, 33)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 33, $this->source); })()), "industry", [], "any", false, false, false, 33), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Quelle</dt><dd>";
        // line 34
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 34, $this->source); })()), "source", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 34, $this->source); })()), "source", [], "any", false, false, false, 34), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Mitarbeiter</dt><dd>";
        // line 35
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, ($context["customer"] ?? null), "employeeCount", [], "any", true, true, false, 35) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 35, $this->source); })()), "employeeCount", [], "any", false, false, false, 35)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 35, $this->source); })()), "employeeCount", [], "any", false, false, false, 35), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Sitzplätze</dt><dd>";
        // line 36
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, ($context["customer"] ?? null), "seats", [], "any", true, true, false, 36) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 36, $this->source); })()), "seats", [], "any", false, false, false, 36)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 36, $this->source); })()), "seats", [], "any", false, false, false, 36), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Digitalisierungsquote</dt><dd>";
        // line 37
        yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 37, $this->source); })()), "digitalizationRate", [], "any", false, false, false, 37))) ? ($this->escaper->escape((CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 37, $this->source); })()), "digitalizationRate", [], "any", false, false, false, 37) . " %"), "html", null, true)) : ("–"));
        yield "</dd></div>
                <div><dt class=\"text-slate-500\">Nachfass-Mails gesendet</dt><dd>";
        // line 38
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 38, $this->source); })()), "followUpCount", [], "any", false, false, false, 38), "html", null, true);
        yield "</dd></div>
                ";
        // line 39
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 39, $this->source); })()), "description", [], "any", false, false, false, 39)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<div class=\"sm:col-span-2\"><dt class=\"text-slate-500\">Beschreibung</dt><dd class=\"whitespace-pre-line\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 39, $this->source); })()), "description", [], "any", false, false, false, 39), "html", null, true);
            yield "</dd></div>";
        }
        // line 40
        yield "                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 40, $this->source); })()), "notes", [], "any", false, false, false, 40)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<div class=\"sm:col-span-2\"><dt class=\"text-slate-500\">Notizen</dt><dd class=\"whitespace-pre-line\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 40, $this->source); })()), "notes", [], "any", false, false, false, 40), "html", null, true);
            yield "</dd></div>";
        }
        // line 41
        yield "            </dl>
        </div>

        <div class=\"card\">
            <div class=\"card-title\">E-Mail-Verlauf</div>
            ";
        // line 46
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::reverse($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 46, $this->source); })()), "emails", [], "any", false, false, false, 46)));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
            // line 47
            yield "                <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["m"], "id", [], "any", false, false, false, 47)]), "html", null, true);
            yield "\" class=\"flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0 hover:bg-slate-50\">
                    <div class=\"min-w-0\">
                        <div class=\"truncate text-sm font-medium\">";
            // line 49
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "isInbound", [], "any", false, false, false, 49)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("⬅") : ("➡"));
            yield " ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "subject", [], "any", false, false, false, 49), "html", null, true);
            yield "</div>
                        <div class=\"text-xs text-slate-500\">";
            // line 50
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "date", [], "any", false, false, false, 50), "d.m.Y H:i"), "html", null, true);
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "aiGenerated", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " · KI";
            }
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "aiSummary", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " · ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "aiSummary", [], "any", false, false, false, 50), "html", null, true);
            }
            yield "</div>
                    </div>
                    <div class=\"flex shrink-0 gap-1\">
                        <span class=\"badge bg-slate-100 text-slate-600\">";
            // line 53
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "type", [], "any", false, false, false, 53), "label", [], "any", false, false, false, 53), "html", null, true);
            yield "</span>
                        ";
            // line 54
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 54)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 54), "badge", [], "any", false, false, false, 54), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 54), "label", [], "any", false, false, false, 54), "html", null, true);
                yield "</span>";
            }
            // line 55
            yield "                        <span class=\"badge ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "status", [], "any", false, false, false, 55), "badge", [], "any", false, false, false, 55), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "status", [], "any", false, false, false, 55), "label", [], "any", false, false, false, 55), "html", null, true);
            yield "</span>
                    </div>
                </a>
            ";
            $context['_iterated'] = true;
        }
        // line 58
        if (!$context['_iterated']) {
            // line 59
            yield "                <p class=\"text-sm text-slate-500\">Noch kein E-Mail-Verkehr.</p>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['m'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 61
        yield "        </div>
    </div>

    <div class=\"space-y-6\">
        <div class=\"card\">
            <div class=\"card-title\">Aktionen</div>
            <div class=\"flex flex-col gap-2\">
                ";
        // line 68
        if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 68, $this->source); })()), "contactEmail", [], "any", false, false, false, 68)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 68, $this->source); })()), "optOut", [], "any", false, false, false, 68)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            // line 69
            yield "                    <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_draft", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 69, $this->source); })()), "id", [], "any", false, false, false, 69), "type" => "acquisition"]), "html", null, true);
            yield "\">
                        <input type=\"hidden\" name=\"_token\" value=\"";
            // line 70
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("draft" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 70, $this->source); })()), "id", [], "any", false, false, false, 70))), "html", null, true);
            yield "\">
                        <button class=\"btn btn-primary w-full\">✨ KI-Akquise-Entwurf</button>
                    </form>
                    <form method=\"post\" action=\"";
            // line 73
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_draft", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 73, $this->source); })()), "id", [], "any", false, false, false, 73), "type" => "followup"]), "html", null, true);
            yield "\">
                        <input type=\"hidden\" name=\"_token\" value=\"";
            // line 74
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("draft" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 74, $this->source); })()), "id", [], "any", false, false, false, 74))), "html", null, true);
            yield "\">
                        <button class=\"btn btn-secondary w-full\">✨ KI-Nachfass-Entwurf</button>
                    </form>
                ";
        } else {
            // line 78
            yield "                    <p class=\"text-sm text-amber-700\">Keine E-Mail-Adresse hinterlegt oder Opt-out aktiv.</p>
                ";
        }
        // line 80
        yield "                <a href=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_new", ["customer" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 80, $this->source); })()), "id", [], "any", false, false, false, 80)]), "html", null, true);
        yield "\" class=\"btn btn-secondary\">✉ E-Mail manuell schreiben</a>
                <form method=\"post\" action=\"";
        // line 81
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_rescore", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 81, $this->source); })()), "id", [], "any", false, false, false, 81)]), "html", null, true);
        yield "\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
        // line 82
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("rescore" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 82, $this->source); })()), "id", [], "any", false, false, false, 82))), "html", null, true);
        yield "\">
                    <button class=\"btn btn-secondary w-full\">🔄 Lead-Score neu berechnen</button>
                </form>
            </div>
        </div>

        <div class=\"card\">
            <div class=\"card-title\">Status ändern</div>
            <form method=\"post\" action=\"";
        // line 90
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_status", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 90, $this->source); })()), "id", [], "any", false, false, false, 90)]), "html", null, true);
        yield "\" class=\"flex gap-2\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 91
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("status" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 91, $this->source); })()), "id", [], "any", false, false, false, 91))), "html", null, true);
        yield "\">
                <select name=\"status\" class=\"w-full rounded-lg border border-slate-300 px-3 py-2 text-sm\">
                    ";
        // line 93
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["statuses"]) || array_key_exists("statuses", $context) ? $context["statuses"] : (function () { throw new RuntimeError('Variable "statuses" does not exist.', 93, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["s"]) {
            yield "<option value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "value", [], "any", false, false, false, 93), "html", null, true);
            yield "\" ";
            yield (string) ((($context["s"] == CoreExtension::getAttribute($this->env, $this->source, (isset($context["customer"]) || array_key_exists("customer", $context) ? $context["customer"] : (function () { throw new RuntimeError('Variable "customer" does not exist.', 93, $this->source); })()), "status", [], "any", false, false, false, 93))) ? ("selected") : (""));
            yield ">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "label", [], "any", false, false, false, 93), "html", null, true);
            yield "</option>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['s'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 94
        yield "                </select>
                <button class=\"btn btn-primary\">OK</button>
            </form>
            <p class=\"mt-3 text-xs text-slate-500\">Der Status wird bei Antworten automatisch durch die KI-Analyse angepasst (z. B. „Interessiert“, „Verloren“).</p>
        </div>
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
        return "customer/show.html.twig";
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
        return array (  357 => 94,  341 => 93,  336 => 91,  332 => 90,  321 => 82,  317 => 81,  312 => 80,  308 => 78,  301 => 74,  297 => 73,  291 => 70,  286 => 69,  284 => 68,  275 => 61,  267 => 59,  265 => 58,  254 => 55,  246 => 54,  242 => 53,  229 => 50,  223 => 49,  217 => 47,  212 => 46,  205 => 41,  198 => 40,  192 => 39,  188 => 38,  184 => 37,  180 => 36,  176 => 35,  172 => 34,  168 => 33,  164 => 32,  152 => 31,  148 => 30,  144 => 29,  140 => 28,  126 => 17,  122 => 16,  118 => 15,  113 => 12,  109 => 11,  105 => 10,  99 => 9,  94 => 7,  90 => 5,  80 => 4,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}{{ customer.company }}{% endblock %}

{% block body %}
<div class=\"mb-6 flex flex-wrap items-start justify-between gap-3\">
    <div>
        <h1 class=\"text-2xl font-bold\">{{ customer.company }}</h1>
        <div class=\"mt-1 flex items-center gap-2\">
            <span class=\"badge {{ customer.status.badge }}\">{{ customer.status.label }}</span>
            <span class=\"badge bg-indigo-100 text-indigo-700\">Score {{ customer.leadScore }}</span>
            {% if customer.optOut %}<span class=\"badge bg-red-100 text-red-700\">Opt-out</span>{% endif %}
        </div>
    </div>
    <div class=\"flex flex-wrap gap-2\">
        <a href=\"{{ path(\x27app_customer_edit\x27, {id: customer.id}) }}\" class=\"btn btn-secondary\">Bearbeiten</a>
        <form method=\"post\" action=\"{{ path(\x27app_customer_delete\x27, {id: customer.id}) }}\" onsubmit=\"return confirm(\x27Kunde und gesamten E-Mail-Verlauf wirklich löschen?\x27)\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete\x27 ~ customer.id) }}\">
            <button class=\"btn btn-danger\">Löschen</button>
        </form>
    </div>
</div>

<div class=\"grid gap-6 lg:grid-cols-3\">
    <div class=\"space-y-6 lg:col-span-2\">
        <div class=\"card\">
            <div class=\"card-title\">Stammdaten</div>
            <dl class=\"grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2\">
                <div><dt class=\"text-slate-500\">Ansprechpartner</dt><dd>{{ customer.contactName ?: \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">E-Mail</dt><dd>{{ customer.contactEmail ?: \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Telefon</dt><dd>{{ customer.phone ?: \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Website</dt><dd>{% if customer.website %}<a class=\"text-indigo-600 hover:underline\" href=\"{{ customer.website }}\" target=\"_blank\" rel=\"noopener noreferrer\">{{ customer.website }}</a>{% else %}–{% endif %}</dd></div>
                <div class=\"sm:col-span-2\"><dt class=\"text-slate-500\">Adresse</dt><dd>{{ customer.fullAddress ?: \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Branche</dt><dd>{{ customer.industry ?: \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Quelle</dt><dd>{{ customer.source ?: \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Mitarbeiter</dt><dd>{{ customer.employeeCount ?? \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Sitzplätze</dt><dd>{{ customer.seats ?? \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Digitalisierungsquote</dt><dd>{{ customer.digitalizationRate is not null ? customer.digitalizationRate ~ \x27 %\x27 : \x27–\x27 }}</dd></div>
                <div><dt class=\"text-slate-500\">Nachfass-Mails gesendet</dt><dd>{{ customer.followUpCount }}</dd></div>
                {% if customer.description %}<div class=\"sm:col-span-2\"><dt class=\"text-slate-500\">Beschreibung</dt><dd class=\"whitespace-pre-line\">{{ customer.description }}</dd></div>{% endif %}
                {% if customer.notes %}<div class=\"sm:col-span-2\"><dt class=\"text-slate-500\">Notizen</dt><dd class=\"whitespace-pre-line\">{{ customer.notes }}</dd></div>{% endif %}
            </dl>
        </div>

        <div class=\"card\">
            <div class=\"card-title\">E-Mail-Verlauf</div>
            {% for m in customer.emails|reverse %}
                <a href=\"{{ path(\x27app_mail_show\x27, {id: m.id}) }}\" class=\"flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0 hover:bg-slate-50\">
                    <div class=\"min-w-0\">
                        <div class=\"truncate text-sm font-medium\">{{ m.isInbound ? \x27⬅\x27 : \x27➡\x27 }} {{ m.subject }}</div>
                        <div class=\"text-xs text-slate-500\">{{ m.date|date(\x27d.m.Y H:i\x27) }}{% if m.aiGenerated %} · KI{% endif %}{% if m.aiSummary %} · {{ m.aiSummary }}{% endif %}</div>
                    </div>
                    <div class=\"flex shrink-0 gap-1\">
                        <span class=\"badge bg-slate-100 text-slate-600\">{{ m.type.label }}</span>
                        {% if m.sentiment %}<span class=\"badge {{ m.sentiment.badge }}\">{{ m.sentiment.label }}</span>{% endif %}
                        <span class=\"badge {{ m.status.badge }}\">{{ m.status.label }}</span>
                    </div>
                </a>
            {% else %}
                <p class=\"text-sm text-slate-500\">Noch kein E-Mail-Verkehr.</p>
            {% endfor %}
        </div>
    </div>

    <div class=\"space-y-6\">
        <div class=\"card\">
            <div class=\"card-title\">Aktionen</div>
            <div class=\"flex flex-col gap-2\">
                {% if customer.contactEmail and not customer.optOut %}
                    <form method=\"post\" action=\"{{ path(\x27app_customer_draft\x27, {id: customer.id, type: \x27acquisition\x27}) }}\">
                        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27draft\x27 ~ customer.id) }}\">
                        <button class=\"btn btn-primary w-full\">✨ KI-Akquise-Entwurf</button>
                    </form>
                    <form method=\"post\" action=\"{{ path(\x27app_customer_draft\x27, {id: customer.id, type: \x27followup\x27}) }}\">
                        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27draft\x27 ~ customer.id) }}\">
                        <button class=\"btn btn-secondary w-full\">✨ KI-Nachfass-Entwurf</button>
                    </form>
                {% else %}
                    <p class=\"text-sm text-amber-700\">Keine E-Mail-Adresse hinterlegt oder Opt-out aktiv.</p>
                {% endif %}
                <a href=\"{{ path(\x27app_mail_new\x27, {customer: customer.id}) }}\" class=\"btn btn-secondary\">✉ E-Mail manuell schreiben</a>
                <form method=\"post\" action=\"{{ path(\x27app_customer_rescore\x27, {id: customer.id}) }}\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27rescore\x27 ~ customer.id) }}\">
                    <button class=\"btn btn-secondary w-full\">🔄 Lead-Score neu berechnen</button>
                </form>
            </div>
        </div>

        <div class=\"card\">
            <div class=\"card-title\">Status ändern</div>
            <form method=\"post\" action=\"{{ path(\x27app_customer_status\x27, {id: customer.id}) }}\" class=\"flex gap-2\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27status\x27 ~ customer.id) }}\">
                <select name=\"status\" class=\"w-full rounded-lg border border-slate-300 px-3 py-2 text-sm\">
                    {% for s in statuses %}<option value=\"{{ s.value }}\" {{ s == customer.status ? \x27selected\x27 }}>{{ s.label }}</option>{% endfor %}
                </select>
                <button class=\"btn btn-primary\">OK</button>
            </form>
            <p class=\"mt-3 text-xs text-slate-500\">Der Status wird bei Antworten automatisch durch die KI-Analyse angepasst (z. B. „Interessiert“, „Verloren“).</p>
        </div>
    </div>
</div>
{% endblock %}
", "customer/show.html.twig", "/home/jens/projects/Leadpilot/templates/customer/show.html.twig");
    }
}
