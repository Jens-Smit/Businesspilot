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

/* mail/show.html.twig */
class __TwigTemplate_8d6b93154f3c86fd457ccab7b1065676 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "mail/show.html.twig"));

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

        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 2, $this->source); })()), "subject", [], "any", false, false, false, 2), "html", null, true);
        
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
        yield "<div class=\"mb-4\">
    <a href=\"";
        // line 6
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 6, $this->source); })()), "isInbound", [], "any", false, false, false, 6)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("inbox") : ((((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 6, $this->source); })()), "isDraft", [], "any", false, false, false, 6)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("drafts") : ("sent"))))]), "html", null, true);
        yield "\" class=\"text-sm text-slate-500 hover:text-slate-800\">← Zurück</a>
</div>

<div class=\"card\">
    <div class=\"mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4\">
        <div class=\"min-w-0\">
            <h1 class=\"text-xl font-bold\">";
        // line 12
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 12, $this->source); })()), "subject", [], "any", false, false, false, 12), "html", null, true);
        yield "</h1>
            <div class=\"mt-2 space-y-0.5 text-sm text-slate-600\">
                <div><span class=\"inline-block w-12 text-slate-400\">Von</span>";
        // line 14
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 14, $this->source); })()), "isInbound", [], "any", false, false, false, 14)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 14, $this->source); })()), "fromAddress", [], "any", false, false, false, 14), "html", null, true)) : ((((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 14, $this->source); })()), "fromAddress", [], "any", false, false, false, 14)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 14, $this->source); })()), "fromAddress", [], "any", false, false, false, 14), "html", null, true)) : ("dein Postfach (beim Senden)"))));
        yield "</div>
                <div><span class=\"inline-block w-12 text-slate-400\">An</span>";
        // line 15
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 15, $this->source); })()), "toAddress", [], "any", false, false, false, 15)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 15, $this->source); })()), "toAddress", [], "any", false, false, false, 15), "html", null, true)) : ("–"));
        yield "</div>
                <div><span class=\"inline-block w-12 text-slate-400\">Datum</span>";
        // line 16
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 16, $this->source); })()), "date", [], "any", false, false, false, 16), "d.m.Y H:i"), "html", null, true);
        yield "</div>
                ";
        // line 17
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 17, $this->source); })()), "customer", [], "any", false, false, false, 17)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 18
            yield "                    <div><span class=\"inline-block w-12 text-slate-400\">Kunde</span><a class=\"text-indigo-600 hover:underline\" href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 18, $this->source); })()), "customer", [], "any", false, false, false, 18), "id", [], "any", false, false, false, 18)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 18, $this->source); })()), "customer", [], "any", false, false, false, 18), "company", [], "any", false, false, false, 18), "html", null, true);
            yield "</a></div>
                ";
        }
        // line 20
        yield "            </div>
        </div>
        <div class=\"flex flex-wrap gap-1.5\">
            <span class=\"badge bg-slate-100 text-slate-600\">";
        // line 23
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 23, $this->source); })()), "type", [], "any", false, false, false, 23), "label", [], "any", false, false, false, 23), "html", null, true);
        yield "</span>
            ";
        // line 24
        if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 24, $this->source); })()), "variant", [], "any", false, false, false, 24)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 24, $this->source); })()), "isInbound", [], "any", false, false, false, 24)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            yield "<span class=\"badge bg-slate-100 text-slate-600\">Vorlage: ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 24, $this->source); })()), "variant", [], "any", false, false, false, 24), "html", null, true);
            yield "</span>";
        }
        // line 25
        yield "            ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 25, $this->source); })()), "aiGenerated", [], "any", false, false, false, 25)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<span class=\"badge bg-violet-100 text-violet-700\">KI-Entwurf</span>";
        }
        // line 26
        yield "            ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 26, $this->source); })()), "sentiment", [], "any", false, false, false, 26)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<span class=\"badge ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 26, $this->source); })()), "sentiment", [], "any", false, false, false, 26), "badge", [], "any", false, false, false, 26), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 26, $this->source); })()), "sentiment", [], "any", false, false, false, 26), "label", [], "any", false, false, false, 26), "html", null, true);
            yield "</span>";
        }
        // line 27
        yield "            <span class=\"badge ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 27, $this->source); })()), "status", [], "any", false, false, false, 27), "badge", [], "any", false, false, false, 27), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 27, $this->source); })()), "status", [], "any", false, false, false, 27), "label", [], "any", false, false, false, 27), "html", null, true);
        yield "</span>
        </div>
    </div>

    ";
        // line 31
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 31, $this->source); })()), "aiSummary", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 32
            yield "        <div class=\"mb-4 rounded-lg border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-900\">
            <strong>KI-Zusammenfassung:</strong> ";
            // line 33
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 33, $this->source); })()), "aiSummary", [], "any", false, false, false, 33), "html", null, true);
            yield "
        </div>
    ";
        }
        // line 36
        yield "
    <div class=\"whitespace-pre-wrap rounded-lg bg-slate-50 p-4 text-sm leading-relaxed\">";
        // line 37
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 37, $this->source); })()), "body", [], "any", false, false, false, 37), "html", null, true);
        yield "</div>

    <div class=\"mt-5 flex flex-wrap gap-2\">
        ";
        // line 40
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 40, $this->source); })()), "isDraft", [], "any", false, false, false, 40)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 41
            yield "            <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41)]), "html", null, true);
            yield "\" class=\"btn btn-secondary\">✏ Bearbeiten</a>
            <form method=\"post\" action=\"";
            // line 42
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_send", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 42, $this->source); })()), "id", [], "any", false, false, false, 42)]), "html", null, true);
            yield "\" onsubmit=\"return confirm(\x27E-Mail jetzt an ";
            yield (string) $this->escaper->escape($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 42, $this->source); })()), "toAddress", [], "any", false, false, false, 42), "js"), "html", null, true);
            yield " senden?\x27)\">
                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 43
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("send" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 43, $this->source); })()), "id", [], "any", false, false, false, 43))), "html", null, true);
            yield "\">
                <button class=\"btn btn-success\">📤 Jetzt senden</button>
            </form>
        ";
        }
        // line 47
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 47, $this->source); })()), "isInbound", [], "any", false, false, false, 47)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 48
            yield "            <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_reply", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 48, $this->source); })()), "id", [], "any", false, false, false, 48)]), "html", null, true);
            yield "\" class=\"flex gap-2\">
                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 49
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("reply" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 49, $this->source); })()), "id", [], "any", false, false, false, 49))), "html", null, true);
            yield "\">
                ";
            // line 50
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 50, $this->source); })()), "customer", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<button name=\"mode\" value=\"ai\" class=\"btn btn-primary\">✨ Antwort mit KI entwerfen</button>";
            }
            // line 51
            yield "                <button name=\"mode\" value=\"blank\" class=\"btn btn-secondary\">↩ Leere Antwort</button>
            </form>
        ";
        }
        // line 54
        yield "        <form method=\"post\" action=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 54, $this->source); })()), "id", [], "any", false, false, false, 54)]), "html", null, true);
        yield "\" onsubmit=\"return confirm(\x27Nachricht wirklich löschen?\x27)\">
            <input type=\"hidden\" name=\"_token\" value=\"";
        // line 55
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["mail"]) || array_key_exists("mail", $context) ? $context["mail"] : (function () { throw new RuntimeError('Variable "mail" does not exist.', 55, $this->source); })()), "id", [], "any", false, false, false, 55))), "html", null, true);
        yield "\">
            <button class=\"btn btn-danger\">🗑 Löschen</button>
        </form>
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
        return "mail/show.html.twig";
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
        return array (  234 => 55,  229 => 54,  224 => 51,  220 => 50,  216 => 49,  211 => 48,  208 => 47,  201 => 43,  195 => 42,  190 => 41,  188 => 40,  182 => 37,  179 => 36,  173 => 33,  170 => 32,  168 => 31,  158 => 27,  149 => 26,  144 => 25,  138 => 24,  134 => 23,  129 => 20,  121 => 18,  119 => 17,  115 => 16,  111 => 15,  107 => 14,  102 => 12,  93 => 6,  90 => 5,  80 => 4,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}{{ mail.subject }}{% endblock %}

{% block body %}
<div class=\"mb-4\">
    <a href=\"{{ path(\x27app_mail_index\x27, {box: mail.isInbound ? \x27inbox\x27 : (mail.isDraft ? \x27drafts\x27 : \x27sent\x27)}) }}\" class=\"text-sm text-slate-500 hover:text-slate-800\">← Zurück</a>
</div>

<div class=\"card\">
    <div class=\"mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4\">
        <div class=\"min-w-0\">
            <h1 class=\"text-xl font-bold\">{{ mail.subject }}</h1>
            <div class=\"mt-2 space-y-0.5 text-sm text-slate-600\">
                <div><span class=\"inline-block w-12 text-slate-400\">Von</span>{{ mail.isInbound ? mail.fromAddress : (mail.fromAddress ?: \x27dein Postfach (beim Senden)\x27) }}</div>
                <div><span class=\"inline-block w-12 text-slate-400\">An</span>{{ mail.toAddress ?: \x27–\x27 }}</div>
                <div><span class=\"inline-block w-12 text-slate-400\">Datum</span>{{ mail.date|date(\x27d.m.Y H:i\x27) }}</div>
                {% if mail.customer %}
                    <div><span class=\"inline-block w-12 text-slate-400\">Kunde</span><a class=\"text-indigo-600 hover:underline\" href=\"{{ path(\x27app_customer_show\x27, {id: mail.customer.id}) }}\">{{ mail.customer.company }}</a></div>
                {% endif %}
            </div>
        </div>
        <div class=\"flex flex-wrap gap-1.5\">
            <span class=\"badge bg-slate-100 text-slate-600\">{{ mail.type.label }}</span>
            {% if mail.variant and not mail.isInbound %}<span class=\"badge bg-slate-100 text-slate-600\">Vorlage: {{ mail.variant }}</span>{% endif %}
            {% if mail.aiGenerated %}<span class=\"badge bg-violet-100 text-violet-700\">KI-Entwurf</span>{% endif %}
            {% if mail.sentiment %}<span class=\"badge {{ mail.sentiment.badge }}\">{{ mail.sentiment.label }}</span>{% endif %}
            <span class=\"badge {{ mail.status.badge }}\">{{ mail.status.label }}</span>
        </div>
    </div>

    {% if mail.aiSummary %}
        <div class=\"mb-4 rounded-lg border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-900\">
            <strong>KI-Zusammenfassung:</strong> {{ mail.aiSummary }}
        </div>
    {% endif %}

    <div class=\"whitespace-pre-wrap rounded-lg bg-slate-50 p-4 text-sm leading-relaxed\">{{ mail.body }}</div>

    <div class=\"mt-5 flex flex-wrap gap-2\">
        {% if mail.isDraft %}
            <a href=\"{{ path(\x27app_mail_edit\x27, {id: mail.id}) }}\" class=\"btn btn-secondary\">✏ Bearbeiten</a>
            <form method=\"post\" action=\"{{ path(\x27app_mail_send\x27, {id: mail.id}) }}\" onsubmit=\"return confirm(\x27E-Mail jetzt an {{ mail.toAddress|e(\x27js\x27) }} senden?\x27)\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27send\x27 ~ mail.id) }}\">
                <button class=\"btn btn-success\">📤 Jetzt senden</button>
            </form>
        {% endif %}
        {% if mail.isInbound %}
            <form method=\"post\" action=\"{{ path(\x27app_mail_reply\x27, {id: mail.id}) }}\" class=\"flex gap-2\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27reply\x27 ~ mail.id) }}\">
                {% if mail.customer %}<button name=\"mode\" value=\"ai\" class=\"btn btn-primary\">✨ Antwort mit KI entwerfen</button>{% endif %}
                <button name=\"mode\" value=\"blank\" class=\"btn btn-secondary\">↩ Leere Antwort</button>
            </form>
        {% endif %}
        <form method=\"post\" action=\"{{ path(\x27app_mail_delete\x27, {id: mail.id}) }}\" onsubmit=\"return confirm(\x27Nachricht wirklich löschen?\x27)\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete\x27 ~ mail.id) }}\">
            <button class=\"btn btn-danger\">🗑 Löschen</button>
        </form>
    </div>
</div>
{% endblock %}
", "mail/show.html.twig", "/home/jens/projects/Leadpilot/templates/mail/show.html.twig");
    }
}
