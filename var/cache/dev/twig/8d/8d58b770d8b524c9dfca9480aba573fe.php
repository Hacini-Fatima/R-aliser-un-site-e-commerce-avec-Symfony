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
class __TwigTemplate_8e62c3acdfc42494404f27b7633af164 extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>";
        // line 5
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <link rel=\"stylesheet\" href=\"";
        // line 6
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\AssetExtension')->getAssetUrl("css/style.css"), "html", null, true);
        yield "\">
</head>
<body>
    <header class=\"header\">
        <div>
            <a href=\"";
        // line 11
        yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_home");
        yield "\"><img src=\"";
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\AssetExtension')->getAssetUrl("images/logo.png"), "html", null, true);
        yield "\" alt=\"Stubborn\" class=\"logo\"></a>
            <p class=\"slogan\">Don\x27t compromise on your look</p>
        </div>
        <nav class=\"main-nav\">
            ";
        // line 15
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 15, $this->source); })()), "user", [], "any", false, false, false, 15)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 16
            yield "                <a href=\"";
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_home");
            yield "\" class=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "request", [], "any", false, false, false, 16), "attributes", [], "any", false, false, false, 16), "get", ["_route"], "method", false, false, false, 16) == "app_home")) ? ("active") : (""));
            yield "\">Accueil</a>
                <a href=\"";
            // line 17
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_products");
            yield "\" class=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "request", [], "any", false, false, false, 17), "attributes", [], "any", false, false, false, 17), "get", ["_route"], "method", false, false, false, 17) == "app_products")) ? ("active") : (""));
            yield "\">Boutique</a>
                <a href=\"";
            // line 18
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_cart");
            yield "\" class=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 18, $this->source); })()), "request", [], "any", false, false, false, 18), "attributes", [], "any", false, false, false, 18), "get", ["_route"], "method", false, false, false, 18) == "app_cart")) ? ("active") : (""));
            yield "\">Panier</a>
                <a href=\"";
            // line 19
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_logout");
            yield "\">Se déconnecter</a>
            ";
        } else {
            // line 21
            yield "                <a href=\"";
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_home");
            yield "\" class=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "request", [], "any", false, false, false, 21), "attributes", [], "any", false, false, false, 21), "get", ["_route"], "method", false, false, false, 21) == "app_home")) ? ("active") : (""));
            yield "\">Accueil</a>
                <a href=\"";
            // line 22
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_login");
            yield "\" class=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 22, $this->source); })()), "request", [], "any", false, false, false, 22), "attributes", [], "any", false, false, false, 22), "get", ["_route"], "method", false, false, false, 22) == "app_login")) ? ("active") : (""));
            yield "\">Se connecter</a>
                <a href=\"";
            // line 23
            yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_register");
            yield "\" class=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 23, $this->source); })()), "request", [], "any", false, false, false, 23), "attributes", [], "any", false, false, false, 23), "get", ["_route"], "method", false, false, false, 23) == "app_register")) ? ("active") : (""));
            yield "\">S\x27inscrire</a>
            ";
        }
        // line 25
        yield "        </nav>
    </header>

    <main>
        ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 29, $this->source); })()), "flashes", ["success"], "method", false, false, false, 29));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            yield "<div class=\"flash-success\">";
            yield (string) $this->escaper->escape($context["message"], "html", null, true);
            yield "</div>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 30
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 30, $this->source); })()), "flashes", ["error"], "method", false, false, false, 30));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            yield "<div class=\"flash-error\">";
            yield (string) $this->escaper->escape($context["message"], "html", null, true);
            yield "</div>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 31
        yield "        ";
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 32
        yield "    </main>

    <footer class=\"footer\">
        <p><strong>Stubborn</strong> - Piccadilly Circus, London W1J 0DA, Royaume-Uni</p>
        <p><a href=\"mailto:stubborn@blabla.com\">stubborn@blabla.com</a></p>
    </footer>
</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Stubborn";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 31
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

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
        return array (  203 => 31,  180 => 5,  162 => 32,  159 => 31,  146 => 30,  134 => 29,  128 => 25,  121 => 23,  115 => 22,  108 => 21,  103 => 19,  97 => 18,  91 => 17,  84 => 16,  82 => 15,  73 => 11,  65 => 6,  61 => 5,  55 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>{% block title %}Stubborn{% endblock %}</title>
    <link rel=\"stylesheet\" href=\"{{ asset(\x27css/style.css\x27) }}\">
</head>
<body>
    <header class=\"header\">
        <div>
            <a href=\"{{ path(\x27app_home\x27) }}\"><img src=\"{{ asset(\x27images/logo.png\x27) }}\" alt=\"Stubborn\" class=\"logo\"></a>
            <p class=\"slogan\">Don\x27t compromise on your look</p>
        </div>
        <nav class=\"main-nav\">
            {% if app.user %}
                <a href=\"{{ path(\x27app_home\x27) }}\" class=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_home\x27 ? \x27active\x27 }}\">Accueil</a>
                <a href=\"{{ path(\x27app_products\x27) }}\" class=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_products\x27 ? \x27active\x27 }}\">Boutique</a>
                <a href=\"{{ path(\x27app_cart\x27) }}\" class=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_cart\x27 ? \x27active\x27 }}\">Panier</a>
                <a href=\"{{ path(\x27app_logout\x27) }}\">Se déconnecter</a>
            {% else %}
                <a href=\"{{ path(\x27app_home\x27) }}\" class=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_home\x27 ? \x27active\x27 }}\">Accueil</a>
                <a href=\"{{ path(\x27app_login\x27) }}\" class=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_login\x27 ? \x27active\x27 }}\">Se connecter</a>
                <a href=\"{{ path(\x27app_register\x27) }}\" class=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_register\x27 ? \x27active\x27 }}\">S\x27inscrire</a>
            {% endif %}
        </nav>
    </header>

    <main>
        {% for message in app.flashes(\x27success\x27) %}<div class=\"flash-success\">{{ message }}</div>{% endfor %}
        {% for message in app.flashes(\x27error\x27) %}<div class=\"flash-error\">{{ message }}</div>{% endfor %}
        {% block body %}{% endblock %}
    </main>

    <footer class=\"footer\">
        <p><strong>Stubborn</strong> - Piccadilly Circus, London W1J 0DA, Royaume-Uni</p>
        <p><a href=\"mailto:stubborn@blabla.com\">stubborn@blabla.com</a></p>
    </footer>
</body>
</html>", "base.html.twig", "C:\\Users\\hacin\\stubborn-shop\\templates\\base.html.twig");
    }
}
