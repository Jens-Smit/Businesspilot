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

/* mail/index.html.twig */
class __TwigTemplate_729f8f676dfe55575cf5c2b0d0cecb4e extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "mail/index.html.twig"));

        // line 2
        $context["titles"] = ["inbox" => "Posteingang", "drafts" => "Entwürfe", "sent" => "Gesendet"];
        // line 1
        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["titles"]) || array_key_exists("titles", $context) ? $context["titles"] : (function () { throw new RuntimeError('Variable "titles" does not exist.', 3, $this->source); })()), (isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 3, $this->source); })()), [], "array", false, false, false, 3), "html", null, true);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<div class=\"mb-6 flex flex-wrap items-center justify-between gap-3\">
    <h1 class=\"text-2xl font-bold\">";
        // line 7
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["titles"]) || array_key_exists("titles", $context) ? $context["titles"] : (function () { throw new RuntimeError('Variable "titles" does not exist.', 7, $this->source); })()), (isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 7, $this->source); })()), [], "array", false, false, false, 7), "html", null, true);
        yield " <span class=\"text-base font-normal text-slate-400\">(";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["mails"]) || array_key_exists("mails", $context) ? $context["mails"] : (function () { throw new RuntimeError('Variable "mails" does not exist.', 7, $this->source); })())), "html", null, true);
        yield ")</span></h1>
    <div class=\"flex gap-2\">
        ";
        // line 9
        if (((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 9, $this->source); })()) == "inbox")) {
            // line 10
            yield "            <form method=\"post\" action=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_fetch");
            yield "\">
                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 11
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("fetch"), "html", null, true);
            yield "\">
                <button class=\"btn btn-secondary\">📥 Jetzt abrufen</button>
            </form>
        ";
        }
        // line 15
        yield "        <a href=\"";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_new");
        yield "\" class=\"btn btn-primary\">+ Neue E-Mail</a>
    </div>
</div>

<div class=\"mb-4 flex gap-1 border-b border-slate-200 text-sm\">
    ";
        // line 20
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["titles"]) || array_key_exists("titles", $context) ? $context["titles"] : (function () { throw new RuntimeError('Variable "titles" does not exist.', 20, $this->source); })()));
        foreach ($context['_seq'] as $context["key"] => $context["label"]) {
            // line 21
            yield "        <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => $context["key"]]), "html", null, true);
            yield "\" class=\"-mb-px border-b-2 px-4 py-2 ";
            yield (string) ((((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 21, $this->source); })()) == $context["key"])) ? ("border-indigo-600 font-semibold text-indigo-700") : ("border-transparent text-slate-500 hover:text-slate-800"));
            yield "\">";
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "</a>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['key'], $context['label'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 23
        yield "</div>

";
        // line 25
        if (((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 25, $this->source); })()) == "drafts")) {
            // line 26
            yield "    <p class=\"mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900\">
        Diese Entwürfe wurden <strong>nicht</strong> gesendet. Öffne einen Entwurf, prüfe/bearbeite ihn und sende ihn bewusst ab.
    </p>
";
        }
        // line 30
        yield "
<div class=\"card overflow-x-auto !p-0\">
    <table class=\"table-base\">
        <thead>
        <tr>
            <th>";
        // line 35
        yield (string) ((((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 35, $this->source); })()) == "inbox")) ? ("Von") : ("An"));
        yield "</th>
            <th>Betreff</th>
            <th>Kunde</th>
            <th>Typ</th>
            <th>Datum</th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 43
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["mails"]) || array_key_exists("mails", $context) ? $context["mails"] : (function () { throw new RuntimeError('Variable "mails" does not exist.', 43, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
            // line 44
            yield "            ";
            $context["unread"] = ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "isInbound", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp) && (null === CoreExtension::getAttribute($this->env, $this->source, $context["m"], "readAt", [], "any", false, false, false, 44)));
            // line 45
            yield "            <tr class=\"cursor-pointer\" onclick=\"window.location=\x27";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["m"], "id", [], "any", false, false, false, 45)]), "html", null, true);
            yield "\x27\">
                <td class=\"";
            // line 46
            yield (string) (((($tmp = (isset($context["unread"]) || array_key_exists("unread", $context) ? $context["unread"] : (function () { throw new RuntimeError('Variable "unread" does not exist.', 46, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("font-semibold") : (""));
            yield "\">";
            yield (string) ((((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 46, $this->source); })()) == "inbox")) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "fromAddress", [], "any", false, false, false, 46), "html", null, true)) : ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "toAddress", [], "any", false, false, false, 46), "html", null, true)));
            yield "</td>
                <td class=\"max-w-md truncate ";
            // line 47
            yield (string) (((($tmp = (isset($context["unread"]) || array_key_exists("unread", $context) ? $context["unread"] : (function () { throw new RuntimeError('Variable "unread" does not exist.', 47, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("font-semibold") : (""));
            yield "\">
                    <a href=\"";
            // line 48
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["m"], "id", [], "any", false, false, false, 48)]), "html", null, true);
            yield "\" class=\"hover:underline\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "subject", [], "any", false, false, false, 48), "html", null, true);
            yield "</a>
                    ";
            // line 49
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "aiGenerated", [], "any", false, false, false, 49)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge ml-1 bg-violet-100 text-violet-700\">KI</span>";
            }
            // line 50
            yield "                </td>
                <td>";
            // line 51
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "customer", [], "any", false, false, false, 51)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<a class=\"text-indigo-600 hover:underline\" href=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "customer", [], "any", false, false, false, 51), "id", [], "any", false, false, false, 51)]), "html", null, true);
                yield "\" onclick=\"event.stopPropagation()\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "customer", [], "any", false, false, false, 51), "company", [], "any", false, false, false, 51), "html", null, true);
                yield "</a>";
            } else {
                yield "<span class=\"text-slate-400\">–</span>";
            }
            yield "</td>
                <td>
                    ";
            // line 53
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 53)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 53), "badge", [], "any", false, false, false, 53), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sentiment", [], "any", false, false, false, 53), "label", [], "any", false, false, false, 53), "html", null, true);
                yield "</span>
                    ";
            } else {
                // line 54
                yield "<span class=\"badge bg-slate-100 text-slate-600\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "type", [], "any", false, false, false, 54), "label", [], "any", false, false, false, 54), "html", null, true);
                yield "</span>";
            }
            // line 55
            yield "                </td>
                <td class=\"whitespace-nowrap text-slate-500\">";
            // line 56
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "date", [], "any", false, false, false, 56), "d.m.Y H:i"), "html", null, true);
            yield "</td>
            </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 58
        if (!$context['_iterated']) {
            // line 59
            yield "            <tr><td colspan=\"5\" class=\"py-10 text-center text-slate-500\">Keine Nachrichten.</td></tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['m'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 61
        yield "        </tbody>
    </table>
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
        return "mail/index.html.twig";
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
        return array (  257 => 61,  249 => 59,  247 => 58,  240 => 56,  237 => 55,  232 => 54,  223 => 53,  210 => 51,  207 => 50,  203 => 49,  197 => 48,  193 => 47,  187 => 46,  182 => 45,  179 => 44,  174 => 43,  163 => 35,  156 => 30,  150 => 26,  148 => 25,  144 => 23,  130 => 21,  126 => 20,  117 => 15,  110 => 11,  105 => 10,  103 => 9,  96 => 7,  93 => 6,  83 => 5,  66 => 3,  58 => 1,  56 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% set titles = {inbox: \x27Posteingang\x27, drafts: \x27Entwürfe\x27, sent: \x27Gesendet\x27} %}
{% block title %}{{ titles[box] }}{% endblock %}

{% block body %}
<div class=\"mb-6 flex flex-wrap items-center justify-between gap-3\">
    <h1 class=\"text-2xl font-bold\">{{ titles[box] }} <span class=\"text-base font-normal text-slate-400\">({{ mails|length }})</span></h1>
    <div class=\"flex gap-2\">
        {% if box == \x27inbox\x27 %}
            <form method=\"post\" action=\"{{ path(\x27app_mail_fetch\x27) }}\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27fetch\x27) }}\">
                <button class=\"btn btn-secondary\">📥 Jetzt abrufen</button>
            </form>
        {% endif %}
        <a href=\"{{ path(\x27app_mail_new\x27) }}\" class=\"btn btn-primary\">+ Neue E-Mail</a>
    </div>
</div>

<div class=\"mb-4 flex gap-1 border-b border-slate-200 text-sm\">
    {% for key, label in titles %}
        <a href=\"{{ path(\x27app_mail_index\x27, {box: key}) }}\" class=\"-mb-px border-b-2 px-4 py-2 {{ box == key ? \x27border-indigo-600 font-semibold text-indigo-700\x27 : \x27border-transparent text-slate-500 hover:text-slate-800\x27 }}\">{{ label }}</a>
    {% endfor %}
</div>

{% if box == \x27drafts\x27 %}
    <p class=\"mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900\">
        Diese Entwürfe wurden <strong>nicht</strong> gesendet. Öffne einen Entwurf, prüfe/bearbeite ihn und sende ihn bewusst ab.
    </p>
{% endif %}

<div class=\"card overflow-x-auto !p-0\">
    <table class=\"table-base\">
        <thead>
        <tr>
            <th>{{ box == \x27inbox\x27 ? \x27Von\x27 : \x27An\x27 }}</th>
            <th>Betreff</th>
            <th>Kunde</th>
            <th>Typ</th>
            <th>Datum</th>
        </tr>
        </thead>
        <tbody>
        {% for m in mails %}
            {% set unread = m.isInbound and m.readAt is null %}
            <tr class=\"cursor-pointer\" onclick=\"window.location=\x27{{ path(\x27app_mail_show\x27, {id: m.id}) }}\x27\">
                <td class=\"{{ unread ? \x27font-semibold\x27 : \x27\x27 }}\">{{ box == \x27inbox\x27 ? m.fromAddress : m.toAddress }}</td>
                <td class=\"max-w-md truncate {{ unread ? \x27font-semibold\x27 : \x27\x27 }}\">
                    <a href=\"{{ path(\x27app_mail_show\x27, {id: m.id}) }}\" class=\"hover:underline\">{{ m.subject }}</a>
                    {% if m.aiGenerated %}<span class=\"badge ml-1 bg-violet-100 text-violet-700\">KI</span>{% endif %}
                </td>
                <td>{% if m.customer %}<a class=\"text-indigo-600 hover:underline\" href=\"{{ path(\x27app_customer_show\x27, {id: m.customer.id}) }}\" onclick=\"event.stopPropagation()\">{{ m.customer.company }}</a>{% else %}<span class=\"text-slate-400\">–</span>{% endif %}</td>
                <td>
                    {% if m.sentiment %}<span class=\"badge {{ m.sentiment.badge }}\">{{ m.sentiment.label }}</span>
                    {% else %}<span class=\"badge bg-slate-100 text-slate-600\">{{ m.type.label }}</span>{% endif %}
                </td>
                <td class=\"whitespace-nowrap text-slate-500\">{{ m.date|date(\x27d.m.Y H:i\x27) }}</td>
            </tr>
        {% else %}
            <tr><td colspan=\"5\" class=\"py-10 text-center text-slate-500\">Keine Nachrichten.</td></tr>
        {% endfor %}
        </tbody>
    </table>
</div>
{% endblock %}
", "mail/index.html.twig", "/home/jens/projects/Leadpilot/templates/mail/index.html.twig");
    }
}
