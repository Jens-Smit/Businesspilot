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

/* base.html.twig */
class __TwigTemplate_dad0a400c52fa3ac0ab8d8d55a1e409d extends Template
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

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'javascripts' => [$this, 'block_javascripts'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"de\" class=\"h-full bg-slate-50\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield " · LeadPilot</title>
    <link rel=\"icon\" href=\"data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🧭</text></svg>\">
    <link rel=\"stylesheet\" href=\"";
        // line 8
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("styles/app.css"), "html", null, true);
        yield "\">
    ";
        // line 9
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 10
        yield "</head>
<body class=\"h-full\">
";
        // line 12
        $context["route"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, true, false, 12), "attributes", [], "any", false, true, false, 12), "get", ["_route"], "method", true, true, false, 12)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "request", [], "any", false, false, false, 12), "attributes", [], "any", false, false, false, 12), "get", ["_route"], "method", false, false, false, 12), "")) : (""));
        // line 13
        $context["box"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 13, $this->source); })()), "request", [], "any", false, false, false, 13), "query", [], "any", false, false, false, 13), "get", ["box", "inbox"], "method", false, false, false, 13);
        // line 14
        yield "<div class=\"flex min-h-full\">
    <aside class=\"hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-slate-900 p-4 text-slate-300 md:flex\">
        <a href=\"";
        // line 16
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard");
        yield "\" class=\"mb-8 flex items-center gap-2 px-2 text-lg font-semibold text-white\">
            <span class=\"text-2xl\">🧭</span> LeadPilot
        </a>
        ";
        // line 19
        $context["nav"] = [["label" => "Dashboard", "icon" => "📊", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard"), "active" => (        // line 20
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 20, $this->source); })()) == "app_dashboard")], ["label" => "Kunden", "icon" => "🏢", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_customer_index"), "active" => (is_string($_v0 =         // line 21
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 21, $this->source); })())) && is_string($_v1 = "app_customer") && str_starts_with($_v0, $_v1))], ["label" => "Posteingang", "icon" => "📥", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => "inbox"]), "active" => ((is_string($_v2 =         // line 22
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 22, $this->source); })())) && is_string($_v3 = "app_mail") && str_starts_with($_v2, $_v3)) && ((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 22, $this->source); })()) == "inbox")), "badge" => $this->env->getFunction('unread_count')->getCallable()()], ["label" => "Entwürfe", "icon" => "📝", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => "drafts"]), "active" => ((is_string($_v4 =         // line 23
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 23, $this->source); })())) && is_string($_v5 = "app_mail") && str_starts_with($_v4, $_v5)) && ((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 23, $this->source); })()) == "drafts")), "badge" => $this->env->getFunction('draft_count')->getCallable()()], ["label" => "Gesendet", "icon" => "📤", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mail_index", ["box" => "sent"]), "active" => ((is_string($_v6 =         // line 24
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 24, $this->source); })())) && is_string($_v7 = "app_mail") && str_starts_with($_v6, $_v7)) && ((isset($context["box"]) || array_key_exists("box", $context) ? $context["box"] : (function () { throw new RuntimeError('Variable "box" does not exist.', 24, $this->source); })()) == "sent"))], ["label" => "Vorlagen", "icon" => "🧩", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_template_index"), "active" => (is_string($_v8 =         // line 25
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 25, $this->source); })())) && is_string($_v9 = "app_template") && str_starts_with($_v8, $_v9))], ["label" => "Produktwissen", "icon" => "📚", "url" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_product_index"), "active" => (is_string($_v10 =         // line 26
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 26, $this->source); })())) && is_string($_v11 = "app_product") && str_starts_with($_v10, $_v11))]];
        // line 28
        yield "        <nav class=\"space-y-1\">
            ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["nav"]) || array_key_exists("nav", $context) ? $context["nav"] : (function () { throw new RuntimeError('Variable "nav" does not exist.', 29, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 30
            yield "                <a href=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, false, 30), "html", null, true);
            yield "\"
                   class=\"flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition ";
            // line 31
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "active", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-indigo-600 text-white") : ("hover:bg-slate-800 hover:text-white"));
            yield "\">
                    <span>";
            // line 32
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icon", [], "any", false, false, false, 32), "html", null, true);
            yield "&nbsp; ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 32), "html", null, true);
            yield "</span>
                    ";
            // line 33
            if ((((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "badge", [], "any", true, true, false, 33)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "badge", [], "any", false, false, false, 33), 0)) : (0)) > 0)) {
                // line 34
                yield "                        <span class=\"rounded-full bg-amber-400 px-2 py-0.5 text-xs font-semibold text-slate-900\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "badge", [], "any", false, false, false, 34), "html", null, true);
                yield "</span>
                    ";
            }
            // line 36
            yield "                </a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 38
        yield "        </nav>
        <p class=\"mt-auto px-2 text-xs text-slate-500\">Lokale Installation · Versand nur manuell</p>
    </aside>

    <div class=\"flex min-w-0 flex-1 flex-col\">
        ";
        // line 44
        yield "        <nav class=\"flex gap-2 overflow-x-auto border-b border-slate-200 bg-white p-2 text-sm md:hidden\">
            ";
        // line 45
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["nav"]) || array_key_exists("nav", $context) ? $context["nav"] : (function () { throw new RuntimeError('Variable "nav" does not exist.', 45, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 46
            yield "                <a href=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, false, 46), "html", null, true);
            yield "\" class=\"whitespace-nowrap rounded-lg px-3 py-1.5 ";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "active", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-indigo-600 text-white") : ("bg-slate-100"));
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 46), "html", null, true);
            yield "</a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 48
        yield "        </nav>

        <main class=\"mx-auto w-full max-w-7xl flex-1 p-4 md:p-8\">
            ";
        // line 51
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 51, $this->source); })()), "flashes", [], "any", false, false, false, 51));
        foreach ($context['_seq'] as $context["type"] => $context["messages"]) {
            // line 52
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 53
                yield "                    <div class=\"mb-4 rounded-lg border px-4 py-3 text-sm flash-";
                yield (string) ((CoreExtension::inFilter($context["type"], ["success", "error", "info", "warning"])) ? ($this->escaper->escape($context["type"], "html", null, true)) : ("info"));
                yield "\">";
                yield (string) $this->escaper->escape($context["message"], "html", null, true);
                yield "</div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 55
            yield "            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['type'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 56
        yield "            ";
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 57
        yield "        </main>
    </div>
</div>
</body>
</html>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 6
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

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\ImportMapRuntime')->importmap("app");
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 56
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  247 => 56,  230 => 9,  213 => 6,  200 => 57,  197 => 56,  190 => 55,  178 => 53,  173 => 52,  169 => 51,  164 => 48,  150 => 46,  146 => 45,  143 => 44,  136 => 38,  128 => 36,  122 => 34,  120 => 33,  114 => 32,  110 => 31,  105 => 30,  101 => 29,  98 => 28,  96 => 26,  95 => 25,  94 => 24,  93 => 23,  92 => 22,  91 => 21,  90 => 20,  89 => 19,  83 => 16,  79 => 14,  77 => 13,  75 => 12,  71 => 10,  69 => 9,  65 => 8,  60 => 6,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"de\" class=\"h-full bg-slate-50\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>{% block title %}Dashboard{% endblock %} · LeadPilot</title>
    <link rel=\"icon\" href=\"data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🧭</text></svg>\">
    <link rel=\"stylesheet\" href=\"{{ asset(\x27styles/app.css\x27) }}\">
    {% block javascripts %}{{ importmap(\x27app\x27) }}{% endblock %}
</head>
<body class=\"h-full\">
{% set route = app.request.attributes.get(\x27_route\x27)|default(\x27\x27) %}
{% set box = app.request.query.get(\x27box\x27, \x27inbox\x27) %}
<div class=\"flex min-h-full\">
    <aside class=\"hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-slate-900 p-4 text-slate-300 md:flex\">
        <a href=\"{{ path(\x27app_dashboard\x27) }}\" class=\"mb-8 flex items-center gap-2 px-2 text-lg font-semibold text-white\">
            <span class=\"text-2xl\">🧭</span> LeadPilot
        </a>
        {% set nav = [
            {label: \x27Dashboard\x27, icon: \x27📊\x27, url: path(\x27app_dashboard\x27), active: route == \x27app_dashboard\x27},
            {label: \x27Kunden\x27, icon: \x27🏢\x27, url: path(\x27app_customer_index\x27), active: route starts with \x27app_customer\x27},
            {label: \x27Posteingang\x27, icon: \x27📥\x27, url: path(\x27app_mail_index\x27, {box: \x27inbox\x27}), active: route starts with \x27app_mail\x27 and box == \x27inbox\x27, badge: unread_count()},
            {label: \x27Entwürfe\x27, icon: \x27📝\x27, url: path(\x27app_mail_index\x27, {box: \x27drafts\x27}), active: route starts with \x27app_mail\x27 and box == \x27drafts\x27, badge: draft_count()},
            {label: \x27Gesendet\x27, icon: \x27📤\x27, url: path(\x27app_mail_index\x27, {box: \x27sent\x27}), active: route starts with \x27app_mail\x27 and box == \x27sent\x27},
            {label: \x27Vorlagen\x27, icon: \x27🧩\x27, url: path(\x27app_template_index\x27), active: route starts with \x27app_template\x27},
            {label: \x27Produktwissen\x27, icon: \x27📚\x27, url: path(\x27app_product_index\x27), active: route starts with \x27app_product\x27},
        ] %}
        <nav class=\"space-y-1\">
            {% for item in nav %}
                <a href=\"{{ item.url }}\"
                   class=\"flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ item.active ? \x27bg-indigo-600 text-white\x27 : \x27hover:bg-slate-800 hover:text-white\x27 }}\">
                    <span>{{ item.icon }}&nbsp; {{ item.label }}</span>
                    {% if item.badge|default(0) > 0 %}
                        <span class=\"rounded-full bg-amber-400 px-2 py-0.5 text-xs font-semibold text-slate-900\">{{ item.badge }}</span>
                    {% endif %}
                </a>
            {% endfor %}
        </nav>
        <p class=\"mt-auto px-2 text-xs text-slate-500\">Lokale Installation · Versand nur manuell</p>
    </aside>

    <div class=\"flex min-w-0 flex-1 flex-col\">
        {# Mobile-Navigation #}
        <nav class=\"flex gap-2 overflow-x-auto border-b border-slate-200 bg-white p-2 text-sm md:hidden\">
            {% for item in nav %}
                <a href=\"{{ item.url }}\" class=\"whitespace-nowrap rounded-lg px-3 py-1.5 {{ item.active ? \x27bg-indigo-600 text-white\x27 : \x27bg-slate-100\x27 }}\">{{ item.label }}</a>
            {% endfor %}
        </nav>

        <main class=\"mx-auto w-full max-w-7xl flex-1 p-4 md:p-8\">
            {% for type, messages in app.flashes %}
                {% for message in messages %}
                    <div class=\"mb-4 rounded-lg border px-4 py-3 text-sm flash-{{ type in [\x27success\x27, \x27error\x27, \x27info\x27, \x27warning\x27] ? type : \x27info\x27 }}\">{{ message }}</div>
                {% endfor %}
            {% endfor %}
            {% block body %}{% endblock %}
        </main>
    </div>
</div>
</body>
</html>
", "base.html.twig", "/home/jens/projects/Leadpilot/templates/base.html.twig");
    }
}
