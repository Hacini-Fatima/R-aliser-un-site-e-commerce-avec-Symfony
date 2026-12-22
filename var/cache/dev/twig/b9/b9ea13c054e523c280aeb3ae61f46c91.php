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
class __TwigTemplate_550765d30a67e6ed0148e634cc4a4259 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "product/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "product/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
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

        yield "Boutique - Stubborn";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 4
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

        // line 5
        yield "<div class=\"shop-layout\">
    <aside class=\"filters\">
        <h3>Fourchette de prix</h3>
        <a href=\"";
        // line 8
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_products", ["min" => 10, "max" => 29]), "html", null, true);
        yield "\">10 à 29 €</a>
        <a href=\"";
        // line 9
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_products", ["min" => 29, "max" => 35]), "html", null, true);
        yield "\">29 à 35 €</a>
        <a href=\"";
        // line 10
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_products", ["min" => 35, "max" => 50]), "html", null, true);
        yield "\">35 à 50 €</a>
        <a href=\"";
        // line 11
        yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_products");
        yield "\">Tous</a>
    </aside>

    <div class=\"product-grid\">
        ";
        // line 15
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 15, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
            // line 16
            yield "            <div class=\"product-card\">
                <img src=\"";
            // line 17
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\AssetExtension')->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, $context["product"], "image", [], "any", false, false, false, 17))), "html", null, true);
            yield "\" alt=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 17), "html", null, true);
            yield "\" class=\"product-image\">
                <p><strong>Nom :</strong> ";
            // line 18
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 18), "html", null, true);
            yield "</p>
                <p><strong>Prix :</strong> ";
            // line 19
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 19) / 100), 2, ",", " "), "html", null, true);
            yield " €</p>
                <a href=\"";
            // line 20
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_product_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["product"], "id", [], "any", false, false, false, 20)]), "html", null, true);
            yield "\" class=\"btn\">VOIR</a>
            </div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 23
        yield "    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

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
        return array (  160 => 23,  150 => 20,  146 => 19,  142 => 18,  136 => 17,  133 => 16,  129 => 15,  122 => 11,  118 => 10,  114 => 9,  110 => 8,  105 => 5,  92 => 4,  69 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Boutique - Stubborn{% endblock %}

{% block body %}
<div class=\"shop-layout\">
    <aside class=\"filters\">
        <h3>Fourchette de prix</h3>
        <a href=\"{{ path(\x27app_products\x27, {min: 10, max: 29}) }}\">10 à 29 €</a>
        <a href=\"{{ path(\x27app_products\x27, {min: 29, max: 35}) }}\">29 à 35 €</a>
        <a href=\"{{ path(\x27app_products\x27, {min: 35, max: 50}) }}\">35 à 50 €</a>
        <a href=\"{{ path(\x27app_products\x27) }}\">Tous</a>
    </aside>

    <div class=\"product-grid\">
        {% for product in products %}
            <div class=\"product-card\">
                <img src=\"{{ asset(\x27images/\x27 ~ product.image) }}\" alt=\"{{ product.name }}\" class=\"product-image\">
                <p><strong>Nom :</strong> {{ product.name }}</p>
                <p><strong>Prix :</strong> {{ (product.price / 100)|number_format(2, \x27,\x27, \x27 \x27) }} €</p>
                <a href=\"{{ path(\x27app_product_show\x27, {id: product.id}) }}\" class=\"btn\">VOIR</a>
            </div>
        {% endfor %}
    </div>
</div>
{% endblock %}", "product/index.html.twig", "C:\\Users\\hacin\\stubborn-shop\\templates\\product\\index.html.twig");
    }
}
