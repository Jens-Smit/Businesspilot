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

/* dashboard/index.html.twig */
class __TwigTemplate_1afd1affe3aeab9eb556e19520666531 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dashboard/index.html.twig"));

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

        yield "Dashboard";
        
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
        yield "<div class=\"mb-6 flex flex-wrap items-center justify-between gap-3\">
    <div>
        <h1 class=\"text-2xl font-bold\">Dashboard</h1>
        <p class=\"text-sm text-slate-500\">Alles Wichtige auf einen Blick – gesendet wird nur, was du freigibst.</p>
    </div>
    <div class=\"flex flex-wrap gap-2\">
        <form method=\"post\" action=\"";
        // line 11
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_fetch");
        yield "\">
            <input type=\"hidden\" name=\"_token\" value=\"";
        // line 12
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("fetch"), "html", null, true);
        yield "\">
            <button class=\"btn btn-secondary\">📥 Mails abrufen</button>
        </form>
        <form method=\"post\" action=\"";
        // line 15
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard_prepare");
        yield "\" onsubmit=\"return confirm(\x27Entwürfe jetzt vorbereiten? Das kann ein bis zwei Minuten dauern.\x27)\">
            <input type=\"hidden\" name=\"_token\" value=\"";
        // line 16
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("prepare"), "html", null, true);
        yield "\">
            <button class=\"btn btn-primary\">✨ Entwürfe jetzt vorbereiten</button>
        </form>
    </div>
</div>

";
        // line 23
        yield "<div class=\"grid grid-cols-2 gap-4 lg:grid-cols-4\">
    <a href=\"";
        // line 24
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => "inbox"]);
        yield "\" class=\"card block hover:border-indigo-300\">
        <div class=\"card-title\">Ungelesene Antworten</div>
        <div class=\"text-3xl font-bold ";
        // line 26
        yield (string) ((((isset($context["unread"]) || array_key_exists("unread", $context) ? $context["unread"] : (function () { throw new RuntimeError('Variable "unread" does not exist.', 26, $this->source); })()) > 0)) ? ("text-amber-600") : (""));
        yield "\">";
        yield (string) $this->escaper->escape((isset($context["unread"]) || array_key_exists("unread", $context) ? $context["unread"] : (function () { throw new RuntimeError('Variable "unread" does not exist.', 26, $this->source); })()), "html", null, true);
        yield "</div>
    </a>
    <a href=\"";
        // line 28
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => "drafts"]);
        yield "\" class=\"card block hover:border-indigo-300\">
        <div class=\"card-title\">Entwürfe zum Senden</div>
        <div class=\"text-3xl font-bold\">";
        // line 30
        yield (string) $this->escaper->escape((((isset($context["draftsAcquisition"]) || array_key_exists("draftsAcquisition", $context) ? $context["draftsAcquisition"] : (function () { throw new RuntimeError('Variable "draftsAcquisition" does not exist.', 30, $this->source); })()) + (isset($context["draftsFollowUp"]) || array_key_exists("draftsFollowUp", $context) ? $context["draftsFollowUp"] : (function () { throw new RuntimeError('Variable "draftsFollowUp" does not exist.', 30, $this->source); })())) + (isset($context["draftsReply"]) || array_key_exists("draftsReply", $context) ? $context["draftsReply"] : (function () { throw new RuntimeError('Variable "draftsReply" does not exist.', 30, $this->source); })())), "html", null, true);
        yield "</div>
        <div class=\"mt-1 text-xs text-slate-500\">";
        // line 31
        yield (string) $this->escaper->escape((isset($context["draftsAcquisition"]) || array_key_exists("draftsAcquisition", $context) ? $context["draftsAcquisition"] : (function () { throw new RuntimeError('Variable "draftsAcquisition" does not exist.', 31, $this->source); })()), "html", null, true);
        yield " Akquise · ";
        yield (string) $this->escaper->escape((isset($context["draftsFollowUp"]) || array_key_exists("draftsFollowUp", $context) ? $context["draftsFollowUp"] : (function () { throw new RuntimeError('Variable "draftsFollowUp" does not exist.', 31, $this->source); })()), "html", null, true);
        yield " Nachfass · ";
        yield (string) $this->escaper->escape((isset($context["draftsReply"]) || array_key_exists("draftsReply", $context) ? $context["draftsReply"] : (function () { throw new RuntimeError('Variable "draftsReply" does not exist.', 31, $this->source); })()), "html", null, true);
        yield " Antworten</div>
    </a>
    <div class=\"card\">
        <div class=\"card-title\">Gesendet (7 Tage)</div>
        <div class=\"text-3xl font-bold\">";
        // line 35
        yield (string) $this->escaper->escape((isset($context["sentWeek"]) || array_key_exists("sentWeek", $context) ? $context["sentWeek"] : (function () { throw new RuntimeError('Variable "sentWeek" does not exist.', 35, $this->source); })()), "html", null, true);
        yield "</div>
        <div class=\"mt-1 text-xs text-slate-500\">Gesamt: ";
        // line 36
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["overview"]) || array_key_exists("overview", $context) ? $context["overview"] : (function () { throw new RuntimeError('Variable "overview" does not exist.', 36, $this->source); })()), "sent", [], "any", false, false, false, 36), "html", null, true);
        yield "</div>
    </div>
    <div class=\"card\">
        <div class=\"card-title\">Rücklaufquote</div>
        <div class=\"text-3xl font-bold\">";
        // line 40
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["overview"]) || array_key_exists("overview", $context) ? $context["overview"] : (function () { throw new RuntimeError('Variable "overview" does not exist.', 40, $this->source); })()), "replyRate", [], "any", false, false, false, 40), "html", null, true);
        yield " %</div>
        <div class=\"mt-1 text-xs text-slate-500\">davon positiv: ";
        // line 41
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["overview"]) || array_key_exists("overview", $context) ? $context["overview"] : (function () { throw new RuntimeError('Variable "overview" does not exist.', 41, $this->source); })()), "engagedRate", [], "any", false, false, false, 41), "html", null, true);
        yield " % (";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["overview"]) || array_key_exists("overview", $context) ? $context["overview"] : (function () { throw new RuntimeError('Variable "overview" does not exist.', 41, $this->source); })()), "engaged", [], "any", false, false, false, 41), "html", null, true);
        yield " von ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["overview"]) || array_key_exists("overview", $context) ? $context["overview"] : (function () { throw new RuntimeError('Variable "overview" does not exist.', 41, $this->source); })()), "sent", [], "any", false, false, false, 41), "html", null, true);
        yield ")</div>
    </div>
</div>

<div class=\"mt-6 grid gap-6 lg:grid-cols-3\">
    ";
        // line 47
        yield "    <div class=\"card lg:col-span-2\">
        <div class=\"card-title\">Lead-Pipeline (";
        // line 48
        yield (string) $this->escaper->escape((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 48, $this->source); })()), "html", null, true);
        yield " Kunden)</div>
        <div class=\"space-y-3\">
            ";
        // line 50
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["statuses"]) || array_key_exists("statuses", $context) ? $context["statuses"] : (function () { throw new RuntimeError('Variable "statuses" does not exist.', 50, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["s"]) {
            // line 51
            yield "                ";
            $context["n"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["byStatus"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["s"], "value", [], "any", false, false, false, 51), [], "array", true, true, false, 51)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["byStatus"]) || array_key_exists("byStatus", $context) ? $context["byStatus"] : (function () { throw new RuntimeError('Variable "byStatus" does not exist.', 51, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["s"], "value", [], "any", false, false, false, 51), [], "array", false, false, false, 51), 0)) : (0));
            // line 52
            yield "                ";
            $context["pct"] = ((((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 52, $this->source); })()) > 0)) ? (Twig\Extension\CoreExtension::round((((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 52, $this->source); })()) / (isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 52, $this->source); })())) * 100))) : (0));
            // line 53
            yield "                <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_index", ["status" => CoreExtension::getAttribute($this->env, $this->source, $context["s"], "value", [], "any", false, false, false, 53)]), "html", null, true);
            yield "\" class=\"block\">
                    <div class=\"mb-1 flex justify-between text-sm\">
                        <span class=\"badge ";
            // line 55
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "badge", [], "any", false, false, false, 55), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "label", [], "any", false, false, false, 55), "html", null, true);
            yield "</span>
                        <span class=\"font-medium\">";
            // line 56
            yield (string) $this->escaper->escape((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 56, $this->source); })()), "html", null, true);
            yield "</span>
                    </div>
                    <div class=\"h-2.5 w-full rounded-full bg-slate-100\">
                        <div class=\"h-2.5 rounded-full ";
            // line 59
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "bar", [], "any", false, false, false, 59), "html", null, true);
            yield "\" style=\"width: ";
            yield (string) $this->escaper->escape(max((isset($context["pct"]) || array_key_exists("pct", $context) ? $context["pct"] : (function () { throw new RuntimeError('Variable "pct" does not exist.', 59, $this->source); })()), ((((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 59, $this->source); })()) > 0)) ? (2) : (0))), "html", null, true);
            yield "%\"></div>
                    </div>
                </a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['s'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 63
        yield "        </div>
    </div>

    ";
        // line 67
        yield "    <div class=\"card\">
        <div class=\"card-title\">Neueste Antworten</div>
        ";
        // line 69
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["latestInbound"]) || array_key_exists("latestInbound", $context) ? $context["latestInbound"] : (function () { throw new RuntimeError('Variable "latestInbound" does not exist.', 69, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
            // line 70
            yield "            <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["m"], "id", [], "any", false, false, false, 70)]), "html", null, true);
            yield "\" class=\"block border-b border-slate-100 py-2.5 last:border-0 hover:bg-slate-50\">
                <div class=\"flex items-center justify-between gap-2\">
                    <span class=\"truncate text-sm ";
            // line 72
            yield (string) (((null === CoreExtension::getAttribute($this->env, $this->source, $context["m"], "readAt", [], "any", false, false, false, 72))) ? ("font-semibold") : (""));
            yield "\">";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "customer", [], "any", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "customer", [], "any", false, false, false, 72), "company", [], "any", false, false, false, 72), "html", null, true)) : ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "fromAddress", [], "any", false, false, false, 72), "html", null, true)));
            yield "</span>
                    ";
            // line 73
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 73)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 73), "badge", [], "any", false, false, false, 73), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 73), "label", [], "any", false, false, false, 73), "html", null, true);
                yield "</span>";
            }
            // line 74
            yield "                </div>
                <div class=\"truncate text-xs text-slate-500\">";
            // line 75
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "subject", [], "any", false, false, false, 75), "html", null, true);
            yield " · ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "date", [], "any", false, false, false, 75), "d.m. H:i"), "html", null, true);
            yield "</div>
            </a>
        ";
            $context['_iterated'] = true;
        }
        // line 77
        if (!$context['_iterated']) {
            // line 78
            yield "            <p class=\"text-sm text-slate-500\">Noch keine Antworten.</p>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['m'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 80
        yield "    </div>
</div>

<div class=\"mt-6 grid gap-6 lg:grid-cols-2\">
    ";
        // line 85
        yield "    <div class=\"card\">
        <div class=\"card-title\">🔥 Interessierte Leads</div>
        ";
        // line 87
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["hotLeads"]) || array_key_exists("hotLeads", $context) ? $context["hotLeads"] : (function () { throw new RuntimeError('Variable "hotLeads" does not exist.', 87, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
            // line 88
            yield "            <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 88)]), "html", null, true);
            yield "\" class=\"flex items-center justify-between border-b border-slate-100 py-2.5 last:border-0 hover:bg-slate-50\">
                <div>
                    <div class=\"text-sm font-medium\">";
            // line 90
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "company", [], "any", false, false, false, 90), "html", null, true);
            yield "</div>
                    <div class=\"text-xs text-slate-500\">";
            // line 91
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "contactName", [], "any", false, false, false, 91), "html", null, true);
            yield " ";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["c"], "city", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(("· " . CoreExtension::getAttribute($this->env, $this->source, $context["c"], "city", [], "any", false, false, false, 91)), "html", null, true)) : (""));
            yield "</div>
                </div>
                <span class=\"badge bg-indigo-100 text-indigo-700\">Score ";
            // line 93
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "leadScore", [], "any", false, false, false, 93), "html", null, true);
            yield "</span>
            </a>
        ";
            $context['_iterated'] = true;
        }
        // line 95
        if (!$context['_iterated']) {
            // line 96
            yield "            <p class=\"text-sm text-slate-500\">Noch keine interessierten Leads.</p>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['c'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 98
        yield "    </div>

    ";
        // line 101
        yield "    <div class=\"card\">
        <div class=\"card-title\">Performance je Vorlage</div>
        ";
        // line 103
        if ((($tmp = (isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 103, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 104
            yield "            <div class=\"overflow-x-auto\">
                <table class=\"table-base\">
                    <thead><tr><th>Variante</th><th class=\"text-right\">Gesendet</th><th class=\"text-right\">Antworten</th><th class=\"text-right\">Positiv</th></tr></thead>
                    <tbody>
                    ";
            // line 108
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 108, $this->source); })()));
            foreach ($context['_seq'] as $context["name"] => $context["v"]) {
                // line 109
                yield "                        <tr>
                            <td>";
                // line 110
                yield (string) $this->escaper->escape($context["name"], "html", null, true);
                yield "</td>
                            <td class=\"text-right\">";
                // line 111
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["v"], "sent", [], "any", false, false, false, 111), "html", null, true);
                yield "</td>
                            <td class=\"text-right\">";
                // line 112
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["v"], "replied", [], "any", false, false, false, 112), "html", null, true);
                yield " <span class=\"text-xs text-slate-400\">(";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["v"], "replyRate", [], "any", false, false, false, 112), "html", null, true);
                yield " %)</span></td>
                            <td class=\"text-right\">";
                // line 113
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["v"], "engaged", [], "any", false, false, false, 113), "html", null, true);
                yield " <span class=\"text-xs text-slate-400\">(";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["v"], "engagedRate", [], "any", false, false, false, 113), "html", null, true);
                yield " %)</span></td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['name'], $context['v'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 116
            yield "                    </tbody>
                </table>
            </div>
        ";
        } else {
            // line 120
            yield "            <p class=\"text-sm text-slate-500\">Sobald Mails gesendet wurden, erscheint hier die Auswertung.</p>
        ";
        }
        // line 122
        yield "    </div>
</div>

";
        // line 126
        yield "<div class=\"card mt-6\">
    <div class=\"mb-3 flex items-center justify-between\">
        <div class=\"card-title !mb-0\">🤖 KI-Auswertung &amp; Optimierung</div>
        <form method=\"post\" action=\"";
        // line 129
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard_optimize");
        yield "\">
            <input type=\"hidden\" name=\"_token\" value=\"";
        // line 130
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("optimize"), "html", null, true);
        yield "\">
            <button class=\"btn btn-secondary btn-sm\">Jetzt auswerten</button>
        </form>
    </div>
    ";
        // line 134
        if ((($tmp = (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 134, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 135
            yield "        <p class=\"mb-2 text-xs text-slate-500\">Stand: ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 135, $this->source); })()), "createdAt", [], "any", false, false, false, 135), "d.m.Y H:i"), "html", null, true);
            yield " · fließt automatisch in neue Entwürfe ein</p>
        <div class=\"whitespace-pre-line text-sm leading-relaxed\">";
            // line 136
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 136, $this->source); })()), "content", [], "any", false, false, false, 136), "html", null, true);
            yield "</div>
        ";
            // line 137
            if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 137, $this->source); })()), "suggestedTemplate", [], "any", false, false, false, 137)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 137, $this->source); })()), "suggestionAdopted", [], "any", false, false, false, 137)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                // line 138
                yield "            <div class=\"mt-4 rounded-lg border border-indigo-200 bg-indigo-50 p-4\">
                <div class=\"text-sm font-semibold text-indigo-900\">Vorschlag für neue Vorlage: ";
                // line 139
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 139, $this->source); })()), "suggestedTemplate", [], "any", false, false, false, 139), "name", [], "any", false, false, false, 139), "html", null, true);
                yield "</div>
                <div class=\"mt-1 text-sm\"><strong>Betreff:</strong> ";
                // line 140
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 140, $this->source); })()), "suggestedTemplate", [], "any", false, false, false, 140), "subject", [], "any", false, false, false, 140), "html", null, true);
                yield "</div>
                <div class=\"mt-1 whitespace-pre-line text-sm text-slate-700\">";
                // line 141
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 141, $this->source); })()), "suggestedTemplate", [], "any", false, false, false, 141), "body", [], "any", false, false, false, 141), "html", null, true);
                yield "</div>
                <form method=\"post\" action=\"";
                // line 142
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_insight_adopt", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 142, $this->source); })()), "id", [], "any", false, false, false, 142)]), "html", null, true);
                yield "\" class=\"mt-3\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
                // line 143
                yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("adopt" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["insight"]) || array_key_exists("insight", $context) ? $context["insight"] : (function () { throw new RuntimeError('Variable "insight" does not exist.', 143, $this->source); })()), "id", [], "any", false, false, false, 143))), "html", null, true);
                yield "\">
                    <button class=\"btn btn-primary btn-sm\">Als Vorlage übernehmen &amp; testen</button>
                </form>
            </div>
        ";
            }
            // line 148
            yield "    ";
        } else {
            // line 149
            yield "        <p class=\"text-sm text-slate-500\">Nach den ersten 10 gesendeten Mails analysiert die KI täglich um 05:30 Uhr, was Antworten erzeugt, und passt die Entwürfe entsprechend an.</p>
    ";
        }
        // line 151
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "dashboard/index.html.twig";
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
        return array (  464 => 151,  460 => 149,  457 => 148,  449 => 143,  445 => 142,  441 => 141,  437 => 140,  433 => 139,  430 => 138,  428 => 137,  424 => 136,  419 => 135,  417 => 134,  410 => 130,  406 => 129,  401 => 126,  396 => 122,  392 => 120,  386 => 116,  374 => 113,  368 => 112,  364 => 111,  360 => 110,  357 => 109,  353 => 108,  347 => 104,  345 => 103,  341 => 101,  337 => 98,  329 => 96,  327 => 95,  320 => 93,  313 => 91,  309 => 90,  303 => 88,  298 => 87,  294 => 85,  288 => 80,  280 => 78,  278 => 77,  269 => 75,  266 => 74,  258 => 73,  252 => 72,  246 => 70,  241 => 69,  237 => 67,  232 => 63,  219 => 59,  213 => 56,  207 => 55,  201 => 53,  198 => 52,  195 => 51,  191 => 50,  186 => 48,  183 => 47,  171 => 41,  167 => 40,  160 => 36,  156 => 35,  145 => 31,  141 => 30,  136 => 28,  129 => 26,  124 => 24,  121 => 23,  112 => 16,  108 => 15,  102 => 12,  98 => 11,  90 => 5,  80 => 4,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Dashboard{% endblock %}

{% block body %}
<div class=\"mb-6 flex flex-wrap items-center justify-between gap-3\">
    <div>
        <h1 class=\"text-2xl font-bold\">Dashboard</h1>
        <p class=\"text-sm text-slate-500\">Alles Wichtige auf einen Blick – gesendet wird nur, was du freigibst.</p>
    </div>
    <div class=\"flex flex-wrap gap-2\">
        <form method=\"post\" action=\"{{ path(\x27app_mail_fetch\x27) }}\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27fetch\x27) }}\">
            <button class=\"btn btn-secondary\">📥 Mails abrufen</button>
        </form>
        <form method=\"post\" action=\"{{ path(\x27app_dashboard_prepare\x27) }}\" onsubmit=\"return confirm(\x27Entwürfe jetzt vorbereiten? Das kann ein bis zwei Minuten dauern.\x27)\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27prepare\x27) }}\">
            <button class=\"btn btn-primary\">✨ Entwürfe jetzt vorbereiten</button>
        </form>
    </div>
</div>

{# KPI-Karten #}
<div class=\"grid grid-cols-2 gap-4 lg:grid-cols-4\">
    <a href=\"{{ path(\x27app_mail_index\x27, {box: \x27inbox\x27}) }}\" class=\"card block hover:border-indigo-300\">
        <div class=\"card-title\">Ungelesene Antworten</div>
        <div class=\"text-3xl font-bold {{ unread > 0 ? \x27text-amber-600\x27 : \x27\x27 }}\">{{ unread }}</div>
    </a>
    <a href=\"{{ path(\x27app_mail_index\x27, {box: \x27drafts\x27}) }}\" class=\"card block hover:border-indigo-300\">
        <div class=\"card-title\">Entwürfe zum Senden</div>
        <div class=\"text-3xl font-bold\">{{ draftsAcquisition + draftsFollowUp + draftsReply }}</div>
        <div class=\"mt-1 text-xs text-slate-500\">{{ draftsAcquisition }} Akquise · {{ draftsFollowUp }} Nachfass · {{ draftsReply }} Antworten</div>
    </a>
    <div class=\"card\">
        <div class=\"card-title\">Gesendet (7 Tage)</div>
        <div class=\"text-3xl font-bold\">{{ sentWeek }}</div>
        <div class=\"mt-1 text-xs text-slate-500\">Gesamt: {{ overview.sent }}</div>
    </div>
    <div class=\"card\">
        <div class=\"card-title\">Rücklaufquote</div>
        <div class=\"text-3xl font-bold\">{{ overview.replyRate }} %</div>
        <div class=\"mt-1 text-xs text-slate-500\">davon positiv: {{ overview.engagedRate }} % ({{ overview.engaged }} von {{ overview.sent }})</div>
    </div>
</div>

<div class=\"mt-6 grid gap-6 lg:grid-cols-3\">
    {# Funnel #}
    <div class=\"card lg:col-span-2\">
        <div class=\"card-title\">Lead-Pipeline ({{ total }} Kunden)</div>
        <div class=\"space-y-3\">
            {% for s in statuses %}
                {% set n = byStatus[s.value]|default(0) %}
                {% set pct = total > 0 ? (n / total * 100)|round : 0 %}
                <a href=\"{{ path(\x27app_customer_index\x27, {status: s.value}) }}\" class=\"block\">
                    <div class=\"mb-1 flex justify-between text-sm\">
                        <span class=\"badge {{ s.badge }}\">{{ s.label }}</span>
                        <span class=\"font-medium\">{{ n }}</span>
                    </div>
                    <div class=\"h-2.5 w-full rounded-full bg-slate-100\">
                        <div class=\"h-2.5 rounded-full {{ s.bar }}\" style=\"width: {{ max(pct, n > 0 ? 2 : 0) }}%\"></div>
                    </div>
                </a>
            {% endfor %}
        </div>
    </div>

    {# Neueste Antworten #}
    <div class=\"card\">
        <div class=\"card-title\">Neueste Antworten</div>
        {% for m in latestInbound %}
            <a href=\"{{ path(\x27app_mail_show\x27, {id: m.id}) }}\" class=\"block border-b border-slate-100 py-2.5 last:border-0 hover:bg-slate-50\">
                <div class=\"flex items-center justify-between gap-2\">
                    <span class=\"truncate text-sm {{ m.readAt is null ? \x27font-semibold\x27 : \x27\x27 }}\">{{ m.customer ? m.customer.company : m.fromAddress }}</span>
                    {% if m.sentiment %}<span class=\"badge {{ m.sentiment.badge }}\">{{ m.sentiment.label }}</span>{% endif %}
                </div>
                <div class=\"truncate text-xs text-slate-500\">{{ m.subject }} · {{ m.date|date(\x27d.m. H:i\x27) }}</div>
            </a>
        {% else %}
            <p class=\"text-sm text-slate-500\">Noch keine Antworten.</p>
        {% endfor %}
    </div>
</div>

<div class=\"mt-6 grid gap-6 lg:grid-cols-2\">
    {# Heiße Leads #}
    <div class=\"card\">
        <div class=\"card-title\">🔥 Interessierte Leads</div>
        {% for c in hotLeads %}
            <a href=\"{{ path(\x27app_customer_show\x27, {id: c.id}) }}\" class=\"flex items-center justify-between border-b border-slate-100 py-2.5 last:border-0 hover:bg-slate-50\">
                <div>
                    <div class=\"text-sm font-medium\">{{ c.company }}</div>
                    <div class=\"text-xs text-slate-500\">{{ c.contactName }} {{ c.city ? \x27· \x27 ~ c.city }}</div>
                </div>
                <span class=\"badge bg-indigo-100 text-indigo-700\">Score {{ c.leadScore }}</span>
            </a>
        {% else %}
            <p class=\"text-sm text-slate-500\">Noch keine interessierten Leads.</p>
        {% endfor %}
    </div>

    {# Vorlagen-Performance #}
    <div class=\"card\">
        <div class=\"card-title\">Performance je Vorlage</div>
        {% if variants %}
            <div class=\"overflow-x-auto\">
                <table class=\"table-base\">
                    <thead><tr><th>Variante</th><th class=\"text-right\">Gesendet</th><th class=\"text-right\">Antworten</th><th class=\"text-right\">Positiv</th></tr></thead>
                    <tbody>
                    {% for name, v in variants %}
                        <tr>
                            <td>{{ name }}</td>
                            <td class=\"text-right\">{{ v.sent }}</td>
                            <td class=\"text-right\">{{ v.replied }} <span class=\"text-xs text-slate-400\">({{ v.replyRate }} %)</span></td>
                            <td class=\"text-right\">{{ v.engaged }} <span class=\"text-xs text-slate-400\">({{ v.engagedRate }} %)</span></td>
                        </tr>
                    {% endfor %}
                    </tbody>
                </table>
            </div>
        {% else %}
            <p class=\"text-sm text-slate-500\">Sobald Mails gesendet wurden, erscheint hier die Auswertung.</p>
        {% endif %}
    </div>
</div>

{# KI-Auswertung #}
<div class=\"card mt-6\">
    <div class=\"mb-3 flex items-center justify-between\">
        <div class=\"card-title !mb-0\">🤖 KI-Auswertung &amp; Optimierung</div>
        <form method=\"post\" action=\"{{ path(\x27app_dashboard_optimize\x27) }}\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27optimize\x27) }}\">
            <button class=\"btn btn-secondary btn-sm\">Jetzt auswerten</button>
        </form>
    </div>
    {% if insight %}
        <p class=\"mb-2 text-xs text-slate-500\">Stand: {{ insight.createdAt|date(\x27d.m.Y H:i\x27) }} · fließt automatisch in neue Entwürfe ein</p>
        <div class=\"whitespace-pre-line text-sm leading-relaxed\">{{ insight.content }}</div>
        {% if insight.suggestedTemplate and not insight.suggestionAdopted %}
            <div class=\"mt-4 rounded-lg border border-indigo-200 bg-indigo-50 p-4\">
                <div class=\"text-sm font-semibold text-indigo-900\">Vorschlag für neue Vorlage: {{ insight.suggestedTemplate.name }}</div>
                <div class=\"mt-1 text-sm\"><strong>Betreff:</strong> {{ insight.suggestedTemplate.subject }}</div>
                <div class=\"mt-1 whitespace-pre-line text-sm text-slate-700\">{{ insight.suggestedTemplate.body }}</div>
                <form method=\"post\" action=\"{{ path(\x27app_insight_adopt\x27, {id: insight.id}) }}\" class=\"mt-3\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27adopt\x27 ~ insight.id) }}\">
                    <button class=\"btn btn-primary btn-sm\">Als Vorlage übernehmen &amp; testen</button>
                </form>
            </div>
        {% endif %}
    {% else %}
        <p class=\"text-sm text-slate-500\">Nach den ersten 10 gesendeten Mails analysiert die KI täglich um 05:30 Uhr, was Antworten erzeugt, und passt die Entwürfe entsprechend an.</p>
    {% endif %}
</div>
{% endblock %}
", "dashboard/index.html.twig", "/home/jens/projects/Leadpilot/templates/dashboard/index.html.twig");
    }
}
