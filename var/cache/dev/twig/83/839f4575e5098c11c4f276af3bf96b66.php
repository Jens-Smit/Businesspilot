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

/* product/index.html.twig */
class __TwigTemplate_fbda17a13154604fdc55dd81829fe110 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "product/index.html.twig"));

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

        yield "Produktwissen";
        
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
        <h1 class=\"text-2xl font-bold\">Produktwissen</h1>
        <p class=\"text-sm text-slate-500\">Hier pflegst du alles zu deiner SaaS-Anwendung. Die KI nutzt es für Akquise-, Nachfass- und Antwortmails.</p>
    </div>
    <a href=\"";
        // line 10
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_product_new");
        yield "\" class=\"btn btn-primary\">+ Neuer Eintrag</a>
</div>

<div class=\"space-y-4\">
    ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["entries"]) || array_key_exists("entries", $context) ? $context["entries"] : (function () { throw new RuntimeError('Variable "entries" does not exist.', 14, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["e"]) {
            // line 15
            yield "        <div class=\"card\">
            <div class=\"mb-2 flex items-start justify-between gap-2\">
                <div class=\"flex items-center gap-2\">
                    <div class=\"font-semibold\">";
            // line 18
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "title", [], "any", false, false, false, 18), "html", null, true);
            yield "</div>
                    ";
            // line 19
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["e"], "pinned", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge bg-indigo-100 text-indigo-700\">📌 angeheftet</span>";
            }
            // line 20
            yield "                </div>
                <div class=\"flex gap-1.5\">
                    <a href=\"";
            // line 22
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_product_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 22)]), "html", null, true);
            yield "\" class=\"btn btn-secondary btn-sm\">Bearbeiten</a>
                    <form method=\"post\" action=\"";
            // line 23
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_product_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 23)]), "html", null, true);
            yield "\" onsubmit=\"return confirm(\x27Eintrag löschen?\x27)\">
                        <input type=\"hidden\" name=\"_token\" value=\"";
            // line 24
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 24))), "html", null, true);
            yield "\">
                        <button class=\"btn btn-danger btn-sm\">Löschen</button>
                    </form>
                </div>
            </div>
            <div class=\"line-clamp-4 whitespace-pre-line text-sm text-slate-600\">";
            // line 29
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "content", [], "any", false, false, false, 29), "html", null, true);
            yield "</div>
            <div class=\"mt-2 text-xs text-slate-400\">Aktualisiert ";
            // line 30
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "updatedAt", [], "any", false, false, false, 30), "d.m.Y H:i"), "html", null, true);
            yield "</div>
        </div>
    ";
            $context['_iterated'] = true;
        }
        // line 32
        if (!$context['_iterated']) {
            // line 33
            yield "        <div class=\"card text-sm text-slate-500\">Noch keine Einträge. Beschreibe Funktionen, Preise, Zielgruppen und typische Einwände deines Produkts.</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['e'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 35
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
        return "product/index.html.twig";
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
        return array (  163 => 35,  155 => 33,  153 => 32,  146 => 30,  142 => 29,  134 => 24,  130 => 23,  126 => 22,  122 => 20,  118 => 19,  114 => 18,  109 => 15,  104 => 14,  97 => 10,  90 => 5,  80 => 4,  63 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Produktwissen{% endblock %}

{% block body %}
<div class=\"mb-6 flex items-center justify-between\">
    <div>
        <h1 class=\"text-2xl font-bold\">Produktwissen</h1>
        <p class=\"text-sm text-slate-500\">Hier pflegst du alles zu deiner SaaS-Anwendung. Die KI nutzt es für Akquise-, Nachfass- und Antwortmails.</p>
    </div>
    <a href=\"{{ path(\x27app_product_new\x27) }}\" class=\"btn btn-primary\">+ Neuer Eintrag</a>
</div>

<div class=\"space-y-4\">
    {% for e in entries %}
        <div class=\"card\">
            <div class=\"mb-2 flex items-start justify-between gap-2\">
                <div class=\"flex items-center gap-2\">
                    <div class=\"font-semibold\">{{ e.title }}</div>
                    {% if e.pinned %}<span class=\"badge bg-indigo-100 text-indigo-700\">📌 angeheftet</span>{% endif %}
                </div>
                <div class=\"flex gap-1.5\">
                    <a href=\"{{ path(\x27app_product_edit\x27, {id: e.id}) }}\" class=\"btn btn-secondary btn-sm\">Bearbeiten</a>
                    <form method=\"post\" action=\"{{ path(\x27app_product_delete\x27, {id: e.id}) }}\" onsubmit=\"return confirm(\x27Eintrag löschen?\x27)\">
                        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete\x27 ~ e.id) }}\">
                        <button class=\"btn btn-danger btn-sm\">Löschen</button>
                    </form>
                </div>
            </div>
            <div class=\"line-clamp-4 whitespace-pre-line text-sm text-slate-600\">{{ e.content }}</div>
            <div class=\"mt-2 text-xs text-slate-400\">Aktualisiert {{ e.updatedAt|date(\x27d.m.Y H:i\x27) }}</div>
        </div>
    {% else %}
        <div class=\"card text-sm text-slate-500\">Noch keine Einträge. Beschreibe Funktionen, Preise, Zielgruppen und typische Einwände deines Produkts.</div>
    {% endfor %}
</div>
{% endblock %}
", "product/index.html.twig", "/home/jens/projects/Leadpilot/templates/product/index.html.twig");
    }
}
