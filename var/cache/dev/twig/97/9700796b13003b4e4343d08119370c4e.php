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

/* admin/index.html.twig */
class __TwigTemplate_bfa54ecba8cfd2ed67d238f66dda0d73 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/index.html.twig"));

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

        yield "Back-Office - Stubborn";
        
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
        yield "<div class=\"admin-container\">
    <h1>Back-Office</h1>

    ";
        // line 9
        yield "    <form method=\"post\" action=\"";
        yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_admin_new");
        yield "\" class=\"admin-form add-form\">
        <input type=\"text\" name=\"name\" placeholder=\"Nom\" required>
        <input type=\"number\" name=\"price\" placeholder=\"Prix (centimes)\" required>
        <input type=\"text\" name=\"image\" placeholder=\"Image\">
        <label><input type=\"checkbox\" name=\"featured\"> En avant</label>
        <input type=\"number\" name=\"stockXS\" placeholder=\"XS\" value=\"2\">
        <input type=\"number\" name=\"stockS\" placeholder=\"S\" value=\"2\">
        <input type=\"number\" name=\"stockM\" placeholder=\"M\" value=\"2\">
        <input type=\"number\" name=\"stockL\" placeholder=\"L\" value=\"2\">
        <input type=\"number\" name=\"stockXL\" placeholder=\"XL\" value=\"2\">
        <button type=\"submit\" class=\"btn\">AJOUTER</button>
    </form>

    ";
        // line 23
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 23, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["p"]) {
            // line 24
            yield "        <div class=\"admin-item\">
            <img src=\"";
            // line 25
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\AssetExtension')->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, $context["p"], "image", [], "any", false, false, false, 25))), "html", null, true);
            yield "\" alt=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "name", [], "any", false, false, false, 25), "html", null, true);
            yield "\" class=\"cart-image\">
            <form method=\"post\" action=\"";
            // line 26
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_admin_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["p"], "id", [], "any", false, false, false, 26)]), "html", null, true);
            yield "\" class=\"admin-form\">
                <input type=\"text\" name=\"name\" value=\"";
            // line 27
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "name", [], "any", false, false, false, 27), "html", null, true);
            yield "\">
                <input type=\"number\" name=\"price\" value=\"";
            // line 28
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "price", [], "any", false, false, false, 28), "html", null, true);
            yield "\">
                <input type=\"text\" name=\"image\" value=\"";
            // line 29
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "image", [], "any", false, false, false, 29), "html", null, true);
            yield "\">
                <label><input type=\"checkbox\" name=\"featured\" ";
            // line 30
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["p"], "featured", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("checked") : (""));
            yield "> En avant</label>
                <input type=\"number\" name=\"stockXS\" value=\"";
            // line 31
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "stockXS", [], "any", false, false, false, 31), "html", null, true);
            yield "\">
                <input type=\"number\" name=\"stockS\" value=\"";
            // line 32
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "stockS", [], "any", false, false, false, 32), "html", null, true);
            yield "\">
                <input type=\"number\" name=\"stockM\" value=\"";
            // line 33
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "stockM", [], "any", false, false, false, 33), "html", null, true);
            yield "\">
                <input type=\"number\" name=\"stockL\" value=\"";
            // line 34
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "stockL", [], "any", false, false, false, 34), "html", null, true);
            yield "\">
                <input type=\"number\" name=\"stockXL\" value=\"";
            // line 35
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "stockXL", [], "any", false, false, false, 35), "html", null, true);
            yield "\">
                <button type=\"submit\" class=\"btn\">MODIFIER</button>
            </form>
            <form method=\"post\" action=\"";
            // line 38
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("app_admin_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["p"], "id", [], "any", false, false, false, 38)]), "html", null, true);
            yield "\">
                <button type=\"submit\" class=\"btn btn-delete\">SUPPRIMER</button>
            </form>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['p'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 43
        yield "</div>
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
        return "admin/index.html.twig";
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
        return array (  195 => 43,  183 => 38,  177 => 35,  173 => 34,  169 => 33,  165 => 32,  161 => 31,  157 => 30,  153 => 29,  149 => 28,  145 => 27,  141 => 26,  135 => 25,  132 => 24,  127 => 23,  110 => 9,  105 => 5,  92 => 4,  69 => 2,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Back-Office - Stubborn{% endblock %}

{% block body %}
<div class=\"admin-container\">
    <h1>Back-Office</h1>

    {# Formulaire d\x27ajout #}
    <form method=\"post\" action=\"{{ path(\x27app_admin_new\x27) }}\" class=\"admin-form add-form\">
        <input type=\"text\" name=\"name\" placeholder=\"Nom\" required>
        <input type=\"number\" name=\"price\" placeholder=\"Prix (centimes)\" required>
        <input type=\"text\" name=\"image\" placeholder=\"Image\">
        <label><input type=\"checkbox\" name=\"featured\"> En avant</label>
        <input type=\"number\" name=\"stockXS\" placeholder=\"XS\" value=\"2\">
        <input type=\"number\" name=\"stockS\" placeholder=\"S\" value=\"2\">
        <input type=\"number\" name=\"stockM\" placeholder=\"M\" value=\"2\">
        <input type=\"number\" name=\"stockL\" placeholder=\"L\" value=\"2\">
        <input type=\"number\" name=\"stockXL\" placeholder=\"XL\" value=\"2\">
        <button type=\"submit\" class=\"btn\">AJOUTER</button>
    </form>

    {# Liste des produits #}
    {% for p in products %}
        <div class=\"admin-item\">
            <img src=\"{{ asset(\x27images/\x27 ~ p.image) }}\" alt=\"{{ p.name }}\" class=\"cart-image\">
            <form method=\"post\" action=\"{{ path(\x27app_admin_edit\x27, {id: p.id}) }}\" class=\"admin-form\">
                <input type=\"text\" name=\"name\" value=\"{{ p.name }}\">
                <input type=\"number\" name=\"price\" value=\"{{ p.price }}\">
                <input type=\"text\" name=\"image\" value=\"{{ p.image }}\">
                <label><input type=\"checkbox\" name=\"featured\" {{ p.featured ? \x27checked\x27 }}> En avant</label>
                <input type=\"number\" name=\"stockXS\" value=\"{{ p.stockXS }}\">
                <input type=\"number\" name=\"stockS\" value=\"{{ p.stockS }}\">
                <input type=\"number\" name=\"stockM\" value=\"{{ p.stockM }}\">
                <input type=\"number\" name=\"stockL\" value=\"{{ p.stockL }}\">
                <input type=\"number\" name=\"stockXL\" value=\"{{ p.stockXL }}\">
                <button type=\"submit\" class=\"btn\">MODIFIER</button>
            </form>
            <form method=\"post\" action=\"{{ path(\x27app_admin_delete\x27, {id: p.id}) }}\">
                <button type=\"submit\" class=\"btn btn-delete\">SUPPRIMER</button>
            </form>
        </div>
    {% endfor %}
</div>
{% endblock %}", "admin/index.html.twig", "C:\\Users\\hacin\\stubborn-shop\\templates\\admin\\index.html.twig");
    }
}
