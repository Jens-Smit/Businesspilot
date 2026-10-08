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

/* template/index.html.twig */
class __TwigTemplate_5044bababe8a0e79b7eadd4da1a39e52 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "template/index.html.twig"));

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

        yield "Vorlagen";
        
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
    <div>
        <h1 class=\"text-2xl font-bold\">E-Mail-Vorlagen</h1>
        <p class=\"text-sm text-slate-500\">Mehrere aktive Vorlagen eines Typs werden automatisch gegeneinander getestet (A/B). Gute Varianten werden häufiger genutzt.</p>
    </div>
    <a href=\"";
        // line 10
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_template_new");
        yield "\" class=\"btn btn-primary\">+ Neue Vorlage</a>
</div>

<div class=\"grid gap-4 lg:grid-cols-2\">
    ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["templates"]) || array_key_exists("templates", $context) ? $context["templates"] : (function () { throw new RuntimeError('Variable "templates" does not exist.', 14, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["t"]) {
            // line 15
            yield "        ";
            $context["s"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["t"], "name", [], "any", false, false, false, 15), [], "array", true, true, false, 15)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 15, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["t"], "name", [], "any", false, false, false, 15), [], "array", false, false, false, 15), null)) : (null));
            // line 16
            yield "        <div class=\"card ";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["t"], "active", [], "any", false, false, false, 16)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : ("opacity-60"));
            yield "\">
            <div class=\"mb-2 flex items-start justify-between gap-2\">
                <div>
                    <div class=\"font-semibold\">";
            // line 19
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["t"], "name", [], "any", false, false, false, 19), "html", null, true);
            yield "</div>
                    <div class=\"mt-1 flex gap-1.5\">
                        <span class=\"badge bg-slate-100 text-slate-600\">";
            // line 21
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["t"], "type", [], "any", false, false, false, 21), "label", [], "any", false, false, false, 21), "html", null, true);
            yield "</span>
                        <span class=\"badge ";
            // line 22
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["t"], "active", [], "any", false, false, false, 22)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-green-100 text-green-700") : ("bg-zinc-200 text-zinc-600"));
            yield "\">";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["t"], "active", [], "any", false, false, false, 22)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("aktiv") : ("inaktiv"));
            yield "</span>
                    </div>
                </div>
                <div class=\"flex gap-1.5\">
                    <a href=\"";
            // line 26
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_template_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["t"], "id", [], "any", false, false, false, 26)]), "html", null, true);
            yield "\" class=\"btn btn-secondary btn-sm\">Bearbeiten</a>
                    <form method=\"post\" action=\"";
            // line 27
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_template_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["t"], "id", [], "any", false, false, false, 27)]), "html", null, true);
            yield "\" onsubmit=\"return confirm(\x27Vorlage löschen?\x27)\">
                        <input type=\"hidden\" name=\"_token\" value=\"";
            // line 28
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["t"], "id", [], "any", false, false, false, 28))), "html", null, true);
            yield "\">
                        <button class=\"btn btn-danger btn-sm\">Löschen</button>
                    </form>
                </div>
            </div>
            <div class=\"text-sm\"><strong>Betreff:</strong> ";
            // line 33
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["t"], "subject", [], "any", false, false, false, 33), "html", null, true);
            yield "</div>
            <div class=\"mt-2 line-clamp-5 whitespace-pre-line text-sm text-slate-600\">";
            // line 34
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["t"], "body", [], "any", false, false, false, 34), "html", null, true);
            yield "</div>
            <div class=\"mt-3 border-t border-slate-100 pt-3 text-xs text-slate-500\">
                ";
            // line 36
            if ((($tmp = (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 36, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 37
                yield "                    Gesendet: <strong>";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 37, $this->source); })()), "sent", [], "any", false, false, false, 37), "html", null, true);
                yield "</strong> · Antworten: <strong>";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 37, $this->source); })()), "replied", [], "any", false, false, false, 37), "html", null, true);
                yield "</strong> (";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 37, $this->source); })()), "replyRate", [], "any", false, false, false, 37), "html", null, true);
                yield " %) · Positiv: <strong>";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 37, $this->source); })()), "engaged", [], "any", false, false, false, 37), "html", null, true);
                yield "</strong> (";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 37, $this->source); })()), "engagedRate", [], "any", false, false, false, 37), "html", null, true);
                yield " %)
                ";
            } else {
                // line 39
                yield "                    Noch keine Auswertung (noch nicht gesendet).
                ";
            }
            // line 41
            yield "            </div>
        </div>
    ";
            $context['_iterated'] = true;
        }
        // line 43
        if (!$context['_iterated']) {
            // line 44
            yield "        <div class=\"card text-sm text-slate-500 lg:col-span-2\">Noch keine Vorlagen. Lege eine an oder führe <code>php bin/console app:seed</code> aus.</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['t'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 46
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
        return "template/index.html.twig";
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
        return array (  198 => 46,  190 => 44,  188 => 43,  182 => 41,  178 => 39,  164 => 37,  162 => 36,  157 => 34,  153 => 33,  145 => 28,  141 => 27,  137 => 26,  128 => 22,  124 => 21,  119 => 19,  112 => 16,  109 => 15,  104 => 14,  97 => 10,  90 => 5,  80 => 4,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Vorlagen{% endblock %}

{% block body %}
<div class=\"mb-6 flex items-center justify-between\">
    <div>
        <h1 class=\"text-2xl font-bold\">E-Mail-Vorlagen</h1>
        <p class=\"text-sm text-slate-500\">Mehrere aktive Vorlagen eines Typs werden automatisch gegeneinander getestet (A/B). Gute Varianten werden häufiger genutzt.</p>
    </div>
    <a href=\"{{ path(\x27app_template_new\x27) }}\" class=\"btn btn-primary\">+ Neue Vorlage</a>
</div>

<div class=\"grid gap-4 lg:grid-cols-2\">
    {% for t in templates %}
        {% set s = stats[t.name]|default(null) %}
        <div class=\"card {{ t.active ? \x27\x27 : \x27opacity-60\x27 }}\">
            <div class=\"mb-2 flex items-start justify-between gap-2\">
                <div>
                    <div class=\"font-semibold\">{{ t.name }}</div>
                    <div class=\"mt-1 flex gap-1.5\">
                        <span class=\"badge bg-slate-100 text-slate-600\">{{ t.type.label }}</span>
                        <span class=\"badge {{ t.active ? \x27bg-green-100 text-green-700\x27 : \x27bg-zinc-200 text-zinc-600\x27 }}\">{{ t.active ? \x27aktiv\x27 : \x27inaktiv\x27 }}</span>
                    </div>
                </div>
                <div class=\"flex gap-1.5\">
                    <a href=\"{{ path(\x27app_template_edit\x27, {id: t.id}) }}\" class=\"btn btn-secondary btn-sm\">Bearbeiten</a>
                    <form method=\"post\" action=\"{{ path(\x27app_template_delete\x27, {id: t.id}) }}\" onsubmit=\"return confirm(\x27Vorlage löschen?\x27)\">
                        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete\x27 ~ t.id) }}\">
                        <button class=\"btn btn-danger btn-sm\">Löschen</button>
                    </form>
                </div>
            </div>
            <div class=\"text-sm\"><strong>Betreff:</strong> {{ t.subject }}</div>
            <div class=\"mt-2 line-clamp-5 whitespace-pre-line text-sm text-slate-600\">{{ t.body }}</div>
            <div class=\"mt-3 border-t border-slate-100 pt-3 text-xs text-slate-500\">
                {% if s %}
                    Gesendet: <strong>{{ s.sent }}</strong> · Antworten: <strong>{{ s.replied }}</strong> ({{ s.replyRate }} %) · Positiv: <strong>{{ s.engaged }}</strong> ({{ s.engagedRate }} %)
                {% else %}
                    Noch keine Auswertung (noch nicht gesendet).
                {% endif %}
            </div>
        </div>
    {% else %}
        <div class=\"card text-sm text-slate-500 lg:col-span-2\">Noch keine Vorlagen. Lege eine an oder führe <code>php bin/console app:seed</code> aus.</div>
    {% endfor %}
</div>
{% endblock %}
", "template/index.html.twig", "/home/jens/projects/Leadpilot/templates/template/index.html.twig");
    }
}
