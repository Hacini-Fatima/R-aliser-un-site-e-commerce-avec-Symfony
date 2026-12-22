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

/* @Security/Collector/security.html.twig */
class __TwigTemplate_1813455b98a886f1b9e35c95e3e16449 extends Template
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
            'page_title' => [$this, 'block_page_title'],
            'head' => [$this, 'block_head'],
            'toolbar' => [$this, 'block_toolbar'],
            'menu' => [$this, 'block_menu'],
            'panel' => [$this, 'block_panel'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Security/Collector/security.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Security/Collector/security.html.twig"));

        $this->parent = $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        yield "Security";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_head(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "head"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "head"));

        // line 6
        yield "    ";
        yield from $this->yieldParentBlock("head", $context, $blocks);
        yield "

    <style>
        #collector-content .decision-log .voter_result td {
            border-top-width: 1px;
            border-bottom-width: 0;
            padding-bottom: 0;
        }

        #collector-content .decision-log .voter_details td {
            border-top-width: 0;
            border-bottom-width: 1px;
            padding-bottom: 0;
        }

        #collector-content .decision-log .voter_details table {
            border: 0;
            margin: 0;
            box-shadow: unset;
        }

        #collector-content .decision-log .voter_details table td {
            border: 0;
            padding: 0 0 8px 0;
        }

        #collector-content .authenticator-name {
            align-items: center;
            display: flex;
            gap: 16px;
        }

        #collector-content .authenticators .toggle-button {
            margin-left: auto;
        }
        #collector-content .authenticators .sf-toggle-on .toggle-button {
            transform: rotate(180deg);
        }
        #collector-content .authenticators .toggle-button svg {
            display: block;
        }

        #collector-content .authenticators th,
        #collector-content .authenticators td {
            vertical-align: baseline;
        }
        #collector-content .authenticators th,
        #collector-content .authenticators td {
            vertical-align: baseline;
        }

        #collector-content .authenticators .label {
            display: block;
            text-align: center;
        }

        #collector-content .authenticator-data {
            box-shadow: none;
            margin: 0;
        }

        #collector-content .authenticator-data tr:first-child th,
        #collector-content .authenticator-data tr:first-child td {
            border-top: 0;
        }

        #collector-content .authenticators .badge {
            color: var(--white);
            display: inline-block;
            margin: 4px 0;
        }
        #collector-content .authenticators .badge.badge-resolved {
            background-color: var(--green-500);
        }
        #collector-content .authenticators .badge.badge-not_resolved {
            background-color: var(--yellow-500);
        }

        #collector-content .roles-diagram {
            position: relative;
        }
        #collector-content .roles-diagram .sf-mermaid {
            margin: 0;
        }
        #collector-content .roles-diagram .btn-zoom {
            position: absolute;
            right: 0;
            top: 0;
        }
        #roles-diagram-dialog {
            background: var(--page-background);
            border: 1px solid var(--table-border-color);
            border-radius: 6px;
            box-shadow: var(--shadow);
            box-sizing: border-box;
            height: calc(100vh - 40px);
            max-height: none;
            max-width: none;
            overflow: hidden;
            padding: 0;
            width: calc(100vw - 40px);
        }
        #roles-diagram-dialog::backdrop {
            background: rgba(0, 0, 0, 0.6);
        }
        #roles-diagram-dialog .dialog-content {
            box-sizing: border-box;
            display: flex;
            height: 100%;
            overflow: auto;
            padding: 20px;
        }
        #roles-diagram-dialog .dialog-content svg {
            flex-shrink: 0;
            margin: auto;
        }
        #roles-diagram-dialog .btn-close {
            position: absolute;
            right: 10px;
            top: 10px;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 130
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_toolbar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "toolbar"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "toolbar"));

        // line 131
        yield "    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 131, $this->source); })()), "firewall", [], "any", false, false, false, 131)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 132
            yield "        ";
            $context["icon"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 133
                yield "            ";
                yield (string) Twig\Extension\CoreExtension::source($this->env, "@Security/Collector/icon.svg");
                yield "
            <span class=\"sf-toolbar-value\">";
                // line 134
                yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "user", [], "any", true, true, false, 134)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 134, $this->source); })()), "user", [], "any", false, false, false, 134), "n/a")) : ("n/a")), "html", null, true);
                yield "</span>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 136
            yield "
        ";
            // line 137
            $context["text"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 138
                yield "            ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 138, $this->source); })()), "impersonated", [], "any", false, false, false, 138)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 139
                    yield "                <div class=\"sf-toolbar-info-group\">
                    <div class=\"sf-toolbar-info-piece\">
                        <b>Impersonator</b>
                        <span>";
                    // line 142
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 142, $this->source); })()), "impersonatorUser", [], "any", false, false, false, 142), "html", null, true);
                    yield "</span>
                    </div>
                </div>
            ";
                }
                // line 146
                yield "
            <div class=\"sf-toolbar-info-group\">
                ";
                // line 148
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 148, $this->source); })()), "enabled", [], "any", false, false, false, 148)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 149
                    yield "                    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 149, $this->source); })()), "token", [], "any", false, false, false, 149)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 150
                        yield "                        <div class=\"sf-toolbar-info-piece\">
                            <b>Logged in as</b>
                            <span>";
                        // line 152
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 152, $this->source); })()), "user", [], "any", false, false, false, 152), "html", null, true);
                        yield "</span>
                        </div>

                        <div class=\"sf-toolbar-info-piece\">
                            <b>Authenticated</b>
                            <span class=\"sf-toolbar-status sf-toolbar-status-";
                        // line 157
                        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 157, $this->source); })()), "authenticated", [], "any", false, false, false, 157)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("green") : ("yellow"));
                        yield "\">";
                        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 157, $this->source); })()), "authenticated", [], "any", false, false, false, 157)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Yes") : ("No"));
                        yield "</span>
                        </div>

                        <div class=\"sf-toolbar-info-piece\">
                            <b>Roles</b>
                            <span>
                                ";
                        // line 163
                        $context["remainingRoles"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 163, $this->source); })()), "roles", [], "any", false, false, false, 163), 1);
                        // line 164
                        yield "                                ";
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 164, $this->source); })()), "roles", [], "any", false, false, false, 164)), "html", null, true);
                        yield "
                                ";
                        // line 165
                        if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["remainingRoles"]) || array_key_exists("remainingRoles", $context) ? $context["remainingRoles"] : (function () { throw new RuntimeError('Variable "remainingRoles" does not exist.', 165, $this->source); })()))) {
                            // line 166
                            yield "                                    +
                                    <abbr title=\"";
                            // line 167
                            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join((isset($context["remainingRoles"]) || array_key_exists("remainingRoles", $context) ? $context["remainingRoles"] : (function () { throw new RuntimeError('Variable "remainingRoles" does not exist.', 167, $this->source); })()), ", "), "html", null, true);
                            yield "\">
                                        ";
                            // line 168
                            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["remainingRoles"]) || array_key_exists("remainingRoles", $context) ? $context["remainingRoles"] : (function () { throw new RuntimeError('Variable "remainingRoles" does not exist.', 168, $this->source); })())), "html", null, true);
                            yield " more
                                    </abbr>
                                ";
                        }
                        // line 171
                        yield "                            </span>
                        </div>

                        ";
                        // line 174
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 174, $this->source); })()), "supportsRoleHierarchy", [], "any", false, false, false, 174)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 175
                            yield "                            <div class=\"sf-toolbar-info-piece\">
                                <b>Inherited Roles</b>
                                <span>
                                    ";
                            // line 178
                            if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 178, $this->source); })()), "inheritedRoles", [], "any", false, false, false, 178))) {
                                // line 179
                                yield "                                        none
                                    ";
                            } else {
                                // line 181
                                yield "                                        ";
                                $context["remainingRoles"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 181, $this->source); })()), "inheritedRoles", [], "any", false, false, false, 181), 1);
                                // line 182
                                yield "                                        ";
                                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 182, $this->source); })()), "inheritedRoles", [], "any", false, false, false, 182)), "html", null, true);
                                yield "
                                        ";
                                // line 183
                                if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["remainingRoles"]) || array_key_exists("remainingRoles", $context) ? $context["remainingRoles"] : (function () { throw new RuntimeError('Variable "remainingRoles" does not exist.', 183, $this->source); })()))) {
                                    // line 184
                                    yield "                                            +
                                            <abbr title=\"";
                                    // line 185
                                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join((isset($context["remainingRoles"]) || array_key_exists("remainingRoles", $context) ? $context["remainingRoles"] : (function () { throw new RuntimeError('Variable "remainingRoles" does not exist.', 185, $this->source); })()), ", "), "html", null, true);
                                    yield "\">
                                                ";
                                    // line 186
                                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["remainingRoles"]) || array_key_exists("remainingRoles", $context) ? $context["remainingRoles"] : (function () { throw new RuntimeError('Variable "remainingRoles" does not exist.', 186, $this->source); })())), "html", null, true);
                                    yield " more
                                            </abbr>
                                        ";
                                }
                                // line 189
                                yield "                                    ";
                            }
                            // line 190
                            yield "                                </span>
                            </div>
                        ";
                        }
                        // line 193
                        yield "
                        <div class=\"sf-toolbar-info-piece\">
                            <b>Token class</b>
                            <span>";
                        // line 196
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Profiler\CodeExtension']->abbrClass($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 196, $this->source); })()), "tokenClass", [], "any", false, false, false, 196), "html", null, true));
                        yield "</span>
                        </div>
                    ";
                    } else {
                        // line 199
                        yield "                        <div class=\"sf-toolbar-info-piece\">
                            <b>Authenticated</b>
                            <span class=\"sf-toolbar-status sf-toolbar-status-yellow\">No</span>
                        </div>
                    ";
                    }
                    // line 204
                    yield "
                    ";
                    // line 205
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 205, $this->source); })()), "firewall", [], "any", false, false, false, 205)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 206
                        yield "                        <div class=\"sf-toolbar-info-piece\">
                            <b>Firewall name</b>
                            <span>";
                        // line 208
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 208, $this->source); })()), "firewall", [], "any", false, false, false, 208), "name", [], "any", false, false, false, 208), "html", null, true);
                        yield "</span>
                        </div>
                    ";
                    }
                    // line 211
                    yield "
                    ";
                    // line 212
                    if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 212, $this->source); })()), "token", [], "any", false, false, false, 212)) && $tmp instanceof Markup ? (string) $tmp : $tmp) && (($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 212, $this->source); })()), "logoutUrl", [], "any", false, false, false, 212)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                        // line 213
                        yield "                        <div class=\"sf-toolbar-info-piece\">
                            <b>Actions</b>
                            <span>
                                ";
                        // line 216
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 216, $this->source); })()), "logoutForm", [], "any", false, false, false, 216)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 217
                            yield "                                    ";
                            yield (string) $this->getMacroNamespace()->call("post_form", [CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 217, $this->source); })()), "logoutForm", [], "any", false, false, false, 217), "Logout"], $context, 217, $this->source);
                            yield "
                                ";
                        } else {
                            // line 219
                            yield "                                    <a href=\"";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 219, $this->source); })()), "logoutUrl", [], "any", false, false, false, 219), "html", null, true);
                            yield "\">Logout</a>
                                ";
                        }
                        // line 221
                        yield "                                ";
                        if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 221, $this->source); })()), "impersonated", [], "any", false, false, false, 221)) && $tmp instanceof Markup ? (string) $tmp : $tmp) && (($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 221, $this->source); })()), "impersonationExitPath", [], "any", false, false, false, 221)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                            // line 222
                            yield "                                    ";
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 222, $this->source); })()), "impersonationExitForm", [], "any", false, false, false, 222)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 223
                                yield "                                        | ";
                                yield (string) $this->getMacroNamespace()->call("post_form", [CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 223, $this->source); })()), "impersonationExitForm", [], "any", false, false, false, 223), "Exit impersonation"], $context, 223, $this->source);
                                yield "
                                    ";
                            } else {
                                // line 225
                                yield "                                        | <a href=\"";
                                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 225, $this->source); })()), "impersonationExitPath", [], "any", false, false, false, 225), "html", null, true);
                                yield "\">Exit impersonation</a>
                                    ";
                            }
                            // line 227
                            yield "                                ";
                        }
                        // line 228
                        yield "                            </span>
                        </div>
                    ";
                    }
                    // line 231
                    yield "                ";
                } else {
                    // line 232
                    yield "                    <div class=\"sf-toolbar-info-piece\">
                        <span>The security is disabled.</span>
                    </div>
                ";
                }
                // line 236
                yield "            </div>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 238
            yield "
        ";
            // line 239
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@WebProfiler/Profiler/toolbar_item.html.twig", ["link" => (isset($context["profiler_url"]) || array_key_exists("profiler_url", $context) ? $context["profiler_url"] : (function () { throw new RuntimeError('Variable "profiler_url" does not exist.', 239, $this->source); })())]);
            yield "
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 243
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "menu"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "menu"));

        // line 244
        yield "    <span class=\"label ";
        yield (string) ((( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 244, $this->source); })()), "firewall", [], "any", false, false, false, 244)) && $tmp instanceof Markup ? (string) $tmp : $tmp) ||  !(($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 244, $this->source); })()), "firewall", [], "any", false, false, false, 244), "security_enabled", [], "any", false, false, false, 244)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) ? ("disabled") : (""));
        yield "\">
        <span class=\"icon\" aria-hidden=\"true\">";
        // line 245
        yield (string) Twig\Extension\CoreExtension::source($this->env, "@Security/Collector/icon.svg");
        yield "</span>
        <strong>Security</strong>
    </span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 250
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_panel(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "panel"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "panel"));

        // line 251
        yield "    <h2>Security</h2>
    ";
        // line 252
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 252, $this->source); })()), "enabled", [], "any", false, false, false, 252)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 253
            yield "        <div class=\"sf-tabs\">
            <div class=\"tab ";
            // line 254
            yield (string) ((( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 254, $this->source); })()), "firewall", [], "any", false, false, false, 254)) && $tmp instanceof Markup ? (string) $tmp : $tmp) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 254, $this->source); })()), "firewall", [], "any", false, false, false, 254), "security_enabled", [], "any", false, false, false, 254)))) ? ("disabled") : (""));
            yield "\">
                <h3 class=\"tab-title\">Firewall</h3>
                <div class=\"tab-content\">
                    ";
            // line 257
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 257, $this->source); })()), "firewall", [], "any", false, false, false, 257)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 258
                yield "                        <div class=\"metrics\">
                            <div class=\"metric\">
                                <span class=\"value\">";
                // line 260
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 260, $this->source); })()), "firewall", [], "any", false, false, false, 260), "name", [], "any", false, false, false, 260), "html", null, true);
                yield "</span>
                                <span class=\"label\">Name</span>
                            </div>
                            <div class=\"metric\">
                                <span class=\"value\">";
                // line 264
                yield (string) Twig\Extension\CoreExtension::source($this->env, (("@WebProfiler/Icon/" . (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 264, $this->source); })()), "firewall", [], "any", false, false, false, 264), "security_enabled", [], "any", false, false, false, 264)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("yes") : ("no"))) . ".svg"));
                yield "</span>
                                <span class=\"label\">Security enabled</span>
                            </div>
                            <div class=\"metric\">
                                <span class=\"value\">";
                // line 268
                yield (string) Twig\Extension\CoreExtension::source($this->env, (("@WebProfiler/Icon/" . (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 268, $this->source); })()), "firewall", [], "any", false, false, false, 268), "stateless", [], "any", false, false, false, 268)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("yes") : ("no"))) . ".svg"));
                yield "</span>
                                <span class=\"label\">Stateless</span>
                            </div>
                        </div>

                        ";
                // line 273
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 273, $this->source); })()), "firewall", [], "any", false, false, false, 273), "security_enabled", [], "any", false, false, false, 273)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 274
                    yield "                            <h4>Configuration</h4>
                            <table>
                                <thead>
                                    <tr>
                                        <th scope=\"col\" class=\"key\">Key</th>
                                        <th scope=\"col\">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>provider</th>
                                        <td>";
                    // line 285
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 285, $this->source); })()), "firewall", [], "any", false, false, false, 285), "provider", [], "any", false, false, false, 285)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 285, $this->source); })()), "firewall", [], "any", false, false, false, 285), "provider", [], "any", false, false, false, 285), "html", null, true)) : ("(none)"));
                    yield "</td>
                                    </tr>
                                    <tr>
                                        <th>context</th>
                                        <td>";
                    // line 289
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 289, $this->source); })()), "firewall", [], "any", false, false, false, 289), "context", [], "any", false, false, false, 289)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 289, $this->source); })()), "firewall", [], "any", false, false, false, 289), "context", [], "any", false, false, false, 289), "html", null, true)) : ("(none)"));
                    yield "</td>
                                    </tr>
                                    <tr>
                                        <th>entry_point</th>
                                        <td>";
                    // line 293
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 293, $this->source); })()), "firewall", [], "any", false, false, false, 293), "entry_point", [], "any", false, false, false, 293)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 293, $this->source); })()), "firewall", [], "any", false, false, false, 293), "entry_point", [], "any", false, false, false, 293), "html", null, true)) : ("(none)"));
                    yield "</td>
                                    </tr>
                                    <tr>
                                        <th>user_checker</th>
                                        <td>";
                    // line 297
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 297, $this->source); })()), "firewall", [], "any", false, false, false, 297), "user_checker", [], "any", false, false, false, 297)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 297, $this->source); })()), "firewall", [], "any", false, false, false, 297), "user_checker", [], "any", false, false, false, 297), "html", null, true)) : ("(none)"));
                    yield "</td>
                                    </tr>
                                    <tr>
                                        <th>access_denied_handler</th>
                                        <td>";
                    // line 301
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 301, $this->source); })()), "firewall", [], "any", false, false, false, 301), "access_denied_handler", [], "any", false, false, false, 301)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 301, $this->source); })()), "firewall", [], "any", false, false, false, 301), "access_denied_handler", [], "any", false, false, false, 301), "html", null, true)) : ("(none)"));
                    yield "</td>
                                    </tr>
                                    <tr>
                                        <th>access_denied_url</th>
                                        <td>";
                    // line 305
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 305, $this->source); })()), "firewall", [], "any", false, false, false, 305), "access_denied_url", [], "any", false, false, false, 305)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 305, $this->source); })()), "firewall", [], "any", false, false, false, 305), "access_denied_url", [], "any", false, false, false, 305), "html", null, true)) : ("(none)"));
                    yield "</td>
                                    </tr>
                                    <tr>
                                        <th>authenticators</th>
                                        <td>";
                    // line 309
                    yield (string) ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 309, $this->source); })()), "firewall", [], "any", false, false, false, 309), "authenticators", [], "any", false, false, false, 309))) ? ("(none)") : ($this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 309, $this->source); })()), "firewall", [], "any", false, false, false, 309), "authenticators", [], "any", false, false, false, 309), 1)));
                    yield "</td>
                                    </tr>
                                </tbody>
                            </table>
                        ";
                }
                // line 314
                yield "                    ";
            }
            // line 315
            yield "                </div>
            </div>

            <div class=\"tab ";
            // line 318
            yield (string) ((((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 318, $this->source); })()), "token", [], "any", false, false, false, 318)) && $tmp instanceof Markup ? (string) $tmp : $tmp) || (($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 318, $this->source); })()), "deauthentication", [], "any", false, false, false, 318)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) ? ("active") : ((((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 318, $this->source); })()), "deauthProfileToken", [], "any", false, false, false, 318)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : ("disabled"))));
            yield "\">
                <h3 class=\"tab-title\">Token</h3>

                <div class=\"tab-content\">
                    ";
            // line 322
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 322, $this->source); })()), "token", [], "any", false, false, false, 322)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 323
                yield "                        <div class=\"metrics\">
                            <div class=\"metric\">
                                <span class=\"value\">";
                // line 325
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 325, $this->source); })()), "user", [], "any", false, false, false, 325), "html", null, true);
                yield "</span>
                                <span class=\"label\">Username</span>
                            </div>

                            <div class=\"metric\">
                                <span class=\"value\">";
                // line 330
                yield (string) Twig\Extension\CoreExtension::source($this->env, (("@WebProfiler/Icon/" . (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 330, $this->source); })()), "authenticated", [], "any", false, false, false, 330)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("yes") : ("no"))) . ".svg"));
                yield "</span>
                                <span class=\"label\">Authenticated</span>
                            </div>

                            ";
                // line 334
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 334, $this->source); })()), "authProfileToken", [], "any", false, false, false, 334)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 335
                    yield "                                <div class=\"metric\">
                                    <span class=\"value\">
                                        <a href=\"";
                    // line 337
                    yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("_profiler", ["token" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 337, $this->source); })()), "authProfileToken", [], "any", false, false, false, 337), "panel" => "security"]), "html", null, true);
                    yield "\">";
                    // line 338
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 338, $this->source); })()), "authProfileToken", [], "any", false, false, false, 338), "html", null, true);
                    // line 339
                    yield "</a>
                                    </span>
                                    <span class=\"label\">From</span>
                                </div>
                            ";
                }
                // line 344
                yield "                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th scope=\"col\" class=\"key\">Property</th>
                                    <th scope=\"col\">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>Roles</th>
                                    <td>
                                        ";
                // line 357
                yield (string) ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 357, $this->source); })()), "roles", [], "any", false, false, false, 357))) ? ("none") : ($this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 357, $this->source); })()), "roles", [], "any", false, false, false, 357), 1)));
                yield "

                                        ";
                // line 359
                if (( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 359, $this->source); })()), "authenticated", [], "any", false, false, false, 359)) && $tmp instanceof Markup ? (string) $tmp : $tmp) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 359, $this->source); })()), "roles", [], "any", false, false, false, 359)))) {
                    // line 360
                    yield "                                            <p class=\"help\">User is not authenticated probably because they have no roles.</p>
                                        ";
                }
                // line 362
                yield "                                    </td>
                                </tr>

                                ";
                // line 365
                if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 365, $this->source); })()), "supportsRoleHierarchy", [], "any", false, false, false, 365)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 365, $this->source); })()), "rolesDiagram", [], "any", false, false, false, 365)))) {
                    // line 366
                    yield "                                <script>
                                    ";
                    // line 367
                    yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Script/Mermaid/mermaid-flowchart-v2.min.js");
                    yield "
                                    const isDarkMode = document.querySelector(\x27body\x27).classList.contains(\x27theme-dark\x27);
                                    mermaid.initialize({
                                        flowchart: {
                                            useMaxWidth: true,
                                        },
                                        securityLevel: \x27loose\x27,
                                        theme: \x27base\x27,
                                        themeVariables: {
                                            darkMode: isDarkMode,
                                            fontFamily: \x27var(--font-family-system)\x27,
                                            fontSize: \x27var(--font-size-body)\x27,
                                            // the properties below don\x27t support CSS variables
                                            primaryColor: isDarkMode ? \x27lightsteelblue\x27 : \x27aliceblue\x27,
                                            primaryTextColor: isDarkMode ? \x27#000\x27 : \x27#000\x27,
                                            primaryBorderColor: isDarkMode ? \x27steelblue\x27 : \x27lightsteelblue\x27,
                                            lineColor: isDarkMode ? \x27#939393\x27 : \x27#d4d4d4\x27,
                                            secondaryColor: isDarkMode ? \x27lightyellow\x27 : \x27lightyellow\x27,
                                            tertiaryColor: isDarkMode ? \x27lightSalmon\x27 : \x27lightSalmon\x27,
                                        }
                                    });
                                    // Mermaid cannot compute the size of the diagram while its tab is hidden,
                                    // so the diagram is rendered only when the tab is displayed
                                    document.addEventListener(\x27DOMContentLoaded\x27, () => {
                                        const mEl = document.querySelector(\x27.sf-mermaid\x27);
                                        const tab = mEl.closest(\x27.tab\x27);
                                        const observer = new MutationObserver(() => {
                                            if (!tab.classList.contains(\x27block\x27)) {
                                                return;
                                            }
                                            observer.disconnect();
                                            mermaid.run({
                                                nodes: [mEl],
                                            });
                                        });
                                        observer.observe(tab, { attributeFilter: [\x27class\x27] });

                                        const dialog = document.getElementById(\x27roles-diagram-dialog\x27);
                                        document.querySelector(\x27.roles-diagram .btn-zoom\x27).addEventListener(\x27click\x27, () => {
                                            const diagram = mEl.querySelector(\x27svg\x27);
                                            if (!diagram) {
                                                return;
                                            }

                                            // the inline diagram is scaled down to fit the panel; the dialog shows it at its natural size
                                            const fullSizeDiagram = diagram.cloneNode(true);
                                            const [, , width, height] = diagram.getAttribute(\x27viewBox\x27).split(\x27 \x27);
                                            fullSizeDiagram.style.maxWidth = \x27none\x27;
                                            fullSizeDiagram.setAttribute(\x27width\x27, width);
                                            fullSizeDiagram.setAttribute(\x27height\x27, height);

                                            dialog.querySelector(\x27.dialog-content\x27).replaceChildren(fullSizeDiagram);
                                            dialog.showModal();
                                        });
                                        dialog.querySelector(\x27.btn-close\x27).addEventListener(\x27click\x27, () => dialog.close());
                                        dialog.addEventListener(\x27click\x27, (e) => e.target === dialog && dialog.close());
                                    });
                                </script>
                                <tr>
                                    <th>Inherited Roles</th>
                                    <td>";
                    // line 427
                    yield (string) ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 427, $this->source); })()), "inheritedRoles", [], "any", false, false, false, 427))) ? ("none") : ($this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 427, $this->source); })()), "inheritedRoles", [], "any", false, false, false, 427), 1)));
                    yield "</td>
                                </tr>
                                <tr>
                                    <th>Available Roles</th>
                                    <td>
                                        <div class=\"roles-diagram\">
                                            <button type=\"button\" class=\"btn btn-sm btn-zoom\" title=\"View the diagram in full size\">
                                                ";
                    // line 434
                    yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/search.svg");
                    yield "
                                            </button>
                                            <pre class=\"sf-mermaid\">
                                                ";
                    // line 437
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 437, $this->source); })()), "rolesDiagram", [], "any", false, false, false, 437), "html", null, true);
                    yield "
                                            </pre>
                                        </div>

                                        <dialog id=\"roles-diagram-dialog\" aria-label=\"Role hierarchy diagram\">
                                            <button type=\"button\" class=\"btn btn-sm btn-close\" title=\"Close\">
                                                ";
                    // line 443
                    yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/close.svg");
                    yield "
                                            </button>
                                            <div class=\"dialog-content\"></div>
                                        </dialog>
                                    </td>
                                </tr>
                                ";
                }
                // line 450
                yield "
                                ";
                // line 451
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 451, $this->source); })()), "token", [], "any", false, false, false, 451)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 452
                    yield "                                <tr>
                                    <th>Token</th>
                                    <td>";
                    // line 454
                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 454, $this->source); })()), "token", [], "any", false, false, false, 454));
                    yield "</td>
                                </tr>
                                ";
                }
                // line 457
                yield "                            </tbody>
                        </table>

                        ";
                // line 460
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 460, $this->source); })()), "deauthentication", [], "any", false, false, false, 460)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 461
                    yield "                            <p class=\"help\">
                                <strong>";
                    // line 462
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 462, $this->source); })()), "deauthentication", [], "any", false, false, false, 462), "user", [], "any", false, false, false, 462), "html", null, true);
                    yield "</strong> was deauthenticated during this request";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 462, $this->source); })()), "deauthentication", [], "any", false, false, false, 462), "reason", [], "any", false, false, false, 462)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " because ";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 462, $this->source); })()), "deauthentication", [], "any", false, false, false, 462), "reason", [], "any", false, false, false, 462), "html", null, true);
                    }
                    yield ", before the current token was set.
                            </p>
                        ";
                }
                // line 465
                yield "                    ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 465, $this->source); })()), "enabled", [], "any", false, false, false, 465)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 466
                yield "                        <div class=\"empty\">
                            <p>
                                ";
                // line 468
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 468, $this->source); })()), "deauthentication", [], "any", false, false, false, 468)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 469
                    yield "                                    <strong>";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 469, $this->source); })()), "deauthentication", [], "any", false, false, false, 469), "user", [], "any", false, false, false, 469), "html", null, true);
                    yield "</strong> has been deauthenticated";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 469, $this->source); })()), "deauthentication", [], "any", false, false, false, 469), "reason", [], "any", false, false, false, 469)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " because ";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 469, $this->source); })()), "deauthentication", [], "any", false, false, false, 469), "reason", [], "any", false, false, false, 469), "html", null, true);
                    }
                    yield ".
                                ";
                } else {
                    // line 471
                    yield "                                    There is no security token.
                                ";
                }
                // line 473
                yield "                                ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 473, $this->source); })()), "deauthProfileToken", [], "any", false, false, false, 473)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 474
                    yield "                                    It was removed in
                                    <a href=\"";
                    // line 475
                    yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Bridge\Twig\Extension\RoutingExtension')->getPath("_profiler", ["token" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 475, $this->source); })()), "deauthProfileToken", [], "any", false, false, false, 475), "panel" => "security"]), "html", null, true);
                    yield "\">";
                    // line 476
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 476, $this->source); })()), "deauthProfileToken", [], "any", false, false, false, 476), "html", null, true);
                    // line 477
                    yield "</a>.
                                ";
                }
                // line 479
                yield "                            </p>

                            ";
                // line 481
                if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 481, $this->source); })()), "deauthentication", [], "any", false, false, false, 481)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 481, $this->source); })()), "deauthentication", [], "any", false, false, false, 481), "providers", [], "any", false, false, false, 481)))) {
                    // line 482
                    yield "                                <p class=\"help\">
                                    User provider";
                    // line 483
                    yield (string) (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 483, $this->source); })()), "deauthentication", [], "any", false, false, false, 483), "providers", [], "any", false, false, false, 483)) > 1)) ? ("s") : (""));
                    yield ":
                                    ";
                    // line 484
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 484, $this->source); })()), "deauthentication", [], "any", false, false, false, 484), "providers", [], "any", false, false, false, 484));
                    $context['loop'] = [
                      'parent' => $context['_parent'],
                      'index0' => 0,
                      'index'  => 1,
                      'first'  => true,
                    ];
                    if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                        $length = count($context['_seq']);
                        $context['loop']['revindex0'] = $length - 1;
                        $context['loop']['revindex'] = $length;
                        $context['loop']['length'] = $length;
                        $context['loop']['last'] = 1 === $length;
                    }
                    foreach ($context['_seq'] as $context["_key"] => $context["providerClass"]) {
                        // line 485
                        yield "                                        ";
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Profiler\CodeExtension']->abbrClass($this->escaper->escape($context["providerClass"], "html", null, true));
                        yield (string) (( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 485)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (", ") : (""));
                        yield "
                                    ";
                        ++$context['loop']['index0'];
                        ++$context['loop']['index'];
                        $context['loop']['first'] = false;
                        if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                            --$context['loop']['revindex0'];
                            --$context['loop']['revindex'];
                            $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                        }
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['providerClass'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 487
                    yield "                                </p>
                            ";
                }
                // line 489
                yield "                        </div>
                    ";
            }
            // line 491
            yield "                </div>
            </div>

            <div class=\"tab ";
            // line 494
            yield (string) ((Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "listeners", [], "any", true, true, false, 494)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 494, $this->source); })()), "listeners", [], "any", false, false, false, 494), [])) : ([])))) ? ("disabled") : (""));
            yield "\">
                <h3 class=\"tab-title\">Listeners</h3>
                <div class=\"tab-content\">
                    ";
            // line 497
            if (Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "listeners", [], "any", true, true, false, 497)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 497, $this->source); })()), "listeners", [], "any", false, false, false, 497), [])) : ([])))) {
                // line 498
                yield "                        <div class=\"empty\">
                            <p>No security listeners have been recorded. Check that debugging is enabled in the kernel.</p>
                        </div>
                    ";
            } else {
                // line 502
                yield "                        <table>
                            <thead>
                            <tr>
                                <th>Listener</th>
                                <th>Duration</th>
                                <th>Response</th>
                            </tr>
                            </thead>

                            ";
                // line 511
                $context["previous_event"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 511, $this->source); })()), "listeners", [], "any", false, false, false, 511));
                // line 512
                yield "                            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 512, $this->source); })()), "listeners", [], "any", false, false, false, 512));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["_key"] => $context["listener"]) {
                    // line 513
                    yield "                                ";
                    if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 513)) && $tmp instanceof Markup ? (string) $tmp : $tmp) || ($context["listener"] != (isset($context["previous_event"]) || array_key_exists("previous_event", $context) ? $context["previous_event"] : (function () { throw new RuntimeError('Variable "previous_event" does not exist.', 513, $this->source); })())))) {
                        // line 514
                        yield "                                    ";
                        if ( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 514)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 515
                            yield "                                        </tbody>
                                    ";
                        }
                        // line 517
                        yield "                                    <tbody>
                                    ";
                        // line 518
                        $context["previous_event"] = $context["listener"];
                        // line 519
                        yield "                                ";
                    }
                    // line 520
                    yield "
                                <tr>
                                    <td class=\"font-normal\">";
                    // line 522
                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["listener"], "stub", [], "any", false, false, false, 522));
                    yield "</td>
                                    <td class=\"no-wrap\">";
                    // line 523
                    yield (string) (((null === CoreExtension::getAttribute($this->env, $this->source, $context["listener"], "time", [], "any", false, false, false, 523))) ? ("(none)") : ($this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%0.2f ms", (CoreExtension::getAttribute($this->env, $this->source, $context["listener"], "time", [], "any", false, false, false, 523) * 1000)), "html", null, true)));
                    yield "</td>
                                    <td class=\"font-normal\">";
                    // line 524
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["listener"], "response", [], "any", false, false, false, 524)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["listener"], "response", [], "any", false, false, false, 524))) : ("(none)"));
                    yield "</td>
                                </tr>

                                ";
                    // line 527
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 527)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 528
                        yield "                                    </tbody>
                                ";
                    }
                    // line 530
                    yield "                            ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['listener'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 531
                yield "                        </table>
                    ";
            }
            // line 533
            yield "                </div>
            </div>

            <div class=\"tab ";
            // line 536
            yield (string) ((Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "authenticators", [], "any", true, true, false, 536)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 536, $this->source); })()), "authenticators", [], "any", false, false, false, 536), [])) : ([])))) ? ("disabled") : (""));
            yield "\">
                <h3 class=\"tab-title\">Authenticators</h3>
                <div class=\"tab-content\">
                    ";
            // line 539
            if ( !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "authenticators", [], "any", true, true, false, 539)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 539, $this->source); })()), "authenticators", [], "any", false, false, false, 539), [])) : ([])))) {
                // line 540
                yield "                        <table class=\"authenticators\">
                            <colgroup>
                                <col>
                                <col style=\"width: 100%\">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope=\"col\">Status</th>
                                <th scope=\"col\">Authenticator</th>
                            </tr>
                            </thead>
                            ";
                // line 551
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 551, $this->source); })()), "authenticators", [], "any", false, false, false, 551));
                foreach ($context['_seq'] as $context["i"] => $context["authenticator"]) {
                    // line 552
                    yield "                                <tr class=\"sf-toggle\"
                                    data-toggle-selector=\"#authenticator-";
                    // line 553
                    yield (string) $this->escaper->escape($context["i"], "html", null, true);
                    yield "\"
                                    data-toggle-initial=\"";
                    // line 554
                    yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "authenticated", [], "any", false, false, false, 554))) ? ("display") : (""));
                    yield "\"
                                >
                                    <td class=\"font-normal text-small\">
                                        ";
                    // line 557
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "authenticated", [], "any", false, false, false, 557)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 558
                        yield "                                            ";
                        [$context["status_text"], $context["label_status"]] =                         ["success", "success"];
                        // line 559
                        yield "                                        ";
                    } elseif ((null === CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "authenticated", [], "any", false, false, false, 559))) {
                        // line 560
                        yield "                                            ";
                        [$context["status_text"], $context["label_status"]] =                         ["skipped", false];
                        // line 561
                        yield "                                        ";
                    } else {
                        // line 562
                        yield "                                            ";
                        [$context["status_text"], $context["label_status"]] =                         ["failure", "error"];
                        // line 563
                        yield "                                        ";
                    }
                    // line 564
                    yield "                                        <span class=\"label ";
                    yield (string) (((($tmp = (isset($context["label_status"]) || array_key_exists("label_status", $context) ? $context["label_status"] : (function () { throw new RuntimeError('Variable "label_status" does not exist.', 564, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(("status-" . (isset($context["label_status"]) || array_key_exists("label_status", $context) ? $context["label_status"] : (function () { throw new RuntimeError('Variable "label_status" does not exist.', 564, $this->source); })())), "html", null, true)) : (""));
                    yield "\">";
                    yield (string) $this->escaper->escape((isset($context["status_text"]) || array_key_exists("status_text", $context) ? $context["status_text"] : (function () { throw new RuntimeError('Variable "status_text" does not exist.', 564, $this->source); })()), "html", null, true);
                    yield "</span>
                                    </td>
                                    <td>
                                        <span class=\"authenticator-name\">
                                            ";
                    // line 568
                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "stub", [], "any", false, false, false, 568));
                    yield "
                                            <button class=\"btn btn-link toggle-button\" type=\"button\">
                                                ";
                    // line 570
                    yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/chevron-down.svg");
                    yield "
                                            </button>
                                        </span>
                                        <div id=\"authenticator-";
                    // line 573
                    yield (string) $this->escaper->escape($context["i"], "html", null, true);
                    yield "\" class=\"font-normal\">
                                            ";
                    // line 574
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "supports", [], "any", false, false, false, 574) === false)) {
                        // line 575
                        yield "                                                <div class=\"empty\">
                                                    <p>This authenticator did not support the request.</p>
                                                    ";
                        // line 577
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "unsupportedReasons", [], "any", true, true, false, 577) && (($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "unsupportedReasons", [], "any", false, false, false, 577))) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                            // line 578
                            yield "                                                        <p>Reason: ";
                            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "unsupportedReasons", [], "any", false, false, false, 578), ", "), "html", null, true);
                            yield "</p>
                                                    ";
                        }
                        // line 580
                        yield "                                                </div>
                                            ";
                    } elseif ((null === CoreExtension::getAttribute($this->env, $this->source,                     // line 581
$context["authenticator"], "authenticated", [], "any", false, false, false, 581))) {
                        // line 582
                        yield "                                                <div class=\"empty\">
                                                    <p>An authenticator ran before this one.</p>
                                                </div>
                                            ";
                    } else {
                        // line 586
                        yield "                                                <table class=\"authenticator-data\">
                                                    <colgroup>
                                                        <col>
                                                        <col style=\"width: 100%\">
                                                    </colgroup>
                                                    <tr>
                                                        <th scope=\"row\">Lazy</th>
                                                        <td>";
                        // line 593
                        yield (string) (((null === CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "supports", [], "any", false, false, false, 593))) ? ("yes") : ("no"));
                        yield "</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope=\"row\">Duration</th>
                                                        <td>";
                        // line 597
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%0.2f ms", (CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "duration", [], "any", false, false, false, 597) * 1000)), "html", null, true);
                        yield "</td>
                                                    </tr>
                                                    ";
                        // line 599
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "passport", [], "any", false, false, false, 599)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 600
                            yield "                                                        <tr>
                                                            <th scope=\"row\">Passport</th>
                                                            <td>";
                            // line 602
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "passport", [], "any", false, false, false, 602));
                            yield "</td>
                                                        </tr>
                                                    ";
                        }
                        // line 605
                        yield "                                                    ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "badges", [], "any", false, false, false, 605)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 606
                            yield "                                                        <tr>
                                                            <th scope=\"row\">Badges</th>
                                                            <td>
                                                                ";
                            // line 609
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "badges", [], "any", false, false, false, 609));
                            foreach ($context['_seq'] as $context["_key"] => $context["badge"]) {
                                // line 610
                                yield "                                                                    <span class=\"badge badge-";
                                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["badge"], "resolved", [], "any", false, false, false, 610)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("resolved") : ("not_resolved"));
                                yield "\">
                                                                        ";
                                // line 611
                                yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Profiler\CodeExtension']->abbrClass($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["badge"], "stub", [], "any", false, false, false, 611), "html", null, true));
                                yield "
                                                                    </span>
                                                                ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['badge'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent);
                            $context += $_parent;
                            // line 614
                            yield "                                                            </td>
                                                        </tr>
                                                    ";
                        }
                        // line 617
                        yield "                                                    ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "exception", [], "any", false, false, false, 617)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 618
                            yield "                                                        <tr>
                                                            <th scope=\"row\">Exception</th>
                                                            <td>";
                            // line 620
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["authenticator"], "exception", [], "any", false, false, false, 620));
                            yield "</td>
                                                        </tr>
                                                    ";
                        }
                        // line 623
                        yield "                                                </table>
                                            ";
                    }
                    // line 625
                    yield "                                        </div>
                                    </td>
                                </tr>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['i'], $context['authenticator'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 629
                yield "                        </table>
                    ";
            } else {
                // line 631
                yield "                        <div class=\"empty\">
                            <p>No authenticators have been recorded. Check previous profiles on your authentication endpoint.</p>
                        </div>
                    ";
            }
            // line 635
            yield "                </div>
            </div>

            <div class=\"tab ";
            // line 638
            yield (string) ((Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "accessDecisionLog", [], "any", true, true, false, 638)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 638, $this->source); })()), "accessDecisionLog", [], "any", false, false, false, 638), [])) : ([])))) ? ("disabled") : (""));
            yield "\">
                <h3 class=\"tab-title\">Access Decision</h3>
                <div class=\"tab-content\">
                    ";
            // line 641
            if ( !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "voters", [], "any", true, true, false, 641)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 641, $this->source); })()), "voters", [], "any", false, false, false, 641), [])) : ([])))) {
                // line 642
                yield "                        <div class=\"metrics\">
                            <div class=\"metric\">
                                <span class=\"value\">";
                // line 644
                yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "voterStrategy", [], "any", true, true, false, 644)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 644, $this->source); })()), "voterStrategy", [], "any", false, false, false, 644), "unknown")) : ("unknown")), "html", null, true);
                yield "</span>
                                <span class=\"label\">Strategy</span>
                            </div>
                        </div>

                        <table class=\"voters\">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Voter class</th>
                                </tr>
                            </thead>

                            <tbody>
                                ";
                // line 658
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 658, $this->source); })()), "voters", [], "any", false, false, false, 658));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["_key"] => $context["voter"]) {
                    // line 659
                    yield "                                    <tr>
                                        <td class=\"font-normal text-small text-muted nowrap\">";
                    // line 660
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 660), "html", null, true);
                    yield "</td>
                                        <td class=\"font-normal\">";
                    // line 661
                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, $context["voter"]);
                    yield "</td>
                                    </tr>
                                ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['voter'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 664
                yield "                            </tbody>
                        </table>
                    ";
            }
            // line 667
            yield "                    ";
            if ( !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "accessDecisionLog", [], "any", true, true, false, 667)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 667, $this->source); })()), "accessDecisionLog", [], "any", false, false, false, 667), [])) : ([])))) {
                // line 668
                yield "                        <h2>Access decision log</h2>

                        <table class=\"decision-log\">
                            <col style=\"width: 30px\">
                            <col style=\"width: 120px\">
                            <col style=\"width: 25%\">
                            <col style=\"width: 60%\">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Result</th>
                                    <th>Attributes</th>
                                    <th>Object</th>
                                </tr>
                            </thead>

                            <tbody>
                                ";
                // line 686
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 686, $this->source); })()), "accessDecisionLog", [], "any", false, false, false, 686));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["_key"] => $context["decision"]) {
                    // line 687
                    yield "                                    <tr class=\"voter_result\">
                                        <td class=\"font-normal text-small text-muted nowrap\">";
                    // line 688
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 688), "html", null, true);
                    yield "</td>
                                        <td class=\"font-normal\">
                                            ";
                    // line 690
                    $context["result"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "result", [], "any", true, true, false, 690) &&  !(null === ($_v0 = CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "result", [], "any", false, false, false, 690))))) ? ([$_v0, $_v0 = null][0]) : (null));
                    // line 691
                    yield "                                            ";
                    if (((isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 691, $this->source); })()) === true)) {
                        // line 692
                        yield "                                                <span class=\"label status-success same-width\">GRANTED</span>
                                            ";
                    } elseif ((                    // line 693
(isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 693, $this->source); })()) === false)) {
                        // line 694
                        yield "                                                <span class=\"label status-error same-width\">DENIED</span>
                                            ";
                    } else {
                        // line 696
                        yield "                                                <span class=\"label status-warning same-width\">ERROR</span>
                                            ";
                    }
                    // line 698
                    yield "                                        </td>
                                        <td>
                                            ";
                    // line 700
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "attributes", [], "any", false, false, false, 700)) == 1)) {
                        // line 701
                        yield "                                                ";
                        $context["attribute"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "attributes", [], "any", false, false, false, 701));
                        // line 702
                        yield "                                                ";
                        if (CoreExtension::getAttribute($this->env, $this->source, ($context["attribute"] ?? null), "expression", [], "any", true, true, false, 702)) {
                            // line 703
                            yield "                                                    Expression: <pre><code>";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["attribute"]) || array_key_exists("attribute", $context) ? $context["attribute"] : (function () { throw new RuntimeError('Variable "attribute" does not exist.', 703, $this->source); })()), "expression", [], "any", false, false, false, 703), "html", null, true);
                            yield "</code></pre>
                                                ";
                        } elseif ((CoreExtension::getAttribute($this->env, $this->source,                         // line 704
(isset($context["attribute"]) || array_key_exists("attribute", $context) ? $context["attribute"] : (function () { throw new RuntimeError('Variable "attribute" does not exist.', 704, $this->source); })()), "type", [], "any", false, false, false, 704) == "string")) {
                            // line 705
                            yield "                                                    ";
                            yield (string) $this->escaper->escape((isset($context["attribute"]) || array_key_exists("attribute", $context) ? $context["attribute"] : (function () { throw new RuntimeError('Variable "attribute" does not exist.', 705, $this->source); })()), "html", null, true);
                            yield "
                                                ";
                        } else {
                            // line 707
                            yield "                                                     ";
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, (isset($context["attribute"]) || array_key_exists("attribute", $context) ? $context["attribute"] : (function () { throw new RuntimeError('Variable "attribute" does not exist.', 707, $this->source); })()));
                            yield "
                                                ";
                        }
                        // line 709
                        yield "                                            ";
                    } else {
                        // line 710
                        yield "                                                ";
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "attributes", [], "any", false, false, false, 710));
                        yield "
                                            ";
                    }
                    // line 712
                    yield "                                        </td>
                                        <td>";
                    // line 713
                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "seek", ["object"], "method", false, false, false, 713));
                    yield "</td>
                                    </tr>
                                    <tr class=\"voter_details\">
                                        <td></td>
                                        <td colspan=\"3\">
                                        ";
                    // line 718
                    if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "voter_details", [], "any", false, false, false, 718))) {
                        // line 719
                        yield "                                            ";
                        $context["voter_details_id"] = ("voter-details-" . CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 719));
                        // line 720
                        yield "                                            <div id=\"";
                        yield (string) $this->escaper->escape((isset($context["voter_details_id"]) || array_key_exists("voter_details_id", $context) ? $context["voter_details_id"] : (function () { throw new RuntimeError('Variable "voter_details_id" does not exist.', 720, $this->source); })()), "html", null, true);
                        yield "\" class=\"sf-toggle-content sf-toggle-hidden\">
                                                <table>
                                                   <tbody>
                                                    ";
                        // line 723
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["decision"], "voter_details", [], "any", false, false, false, 723));
                        foreach ($context['_seq'] as $context["_key"] => $context["voter_detail"]) {
                            // line 724
                            yield "                                                        <tr>
                                                            <td class=\"font-normal\">";
                            // line 725
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["voter_detail"], "class", [], "array", false, false, false, 725));
                            yield "</td>
                                                            ";
                            // line 726
                            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 726, $this->source); })()), "voterStrategy", [], "any", false, false, false, 726) == "unanimous")) {
                                // line 727
                                yield "                                                            <td class=\"font-normal text-small\">attribute ";
                                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["voter_detail"], "attributes", [], "array", false, false, false, 727), 0, [], "array", false, false, false, 727), "html", null, true);
                                yield "</td>
                                                            ";
                            }
                            // line 729
                            yield "                                                            <td class=\"font-normal text-small\">
                                                                ";
                            // line 730
                            if ((CoreExtension::getAttribute($this->env, $this->source, $context["voter_detail"], "vote", [], "array", false, false, false, 730) == Twig\Extension\CoreExtension::constant("Symfony\\Component\\Security\\Core\\Authorization\\Voter\\VoterInterface::ACCESS_GRANTED"))) {
                                // line 731
                                yield "                                                                    GRANTED
                                                                ";
                            } elseif ((CoreExtension::getAttribute($this->env, $this->source,                             // line 732
$context["voter_detail"], "vote", [], "array", false, false, false, 732) == Twig\Extension\CoreExtension::constant("Symfony\\Component\\Security\\Core\\Authorization\\Voter\\VoterInterface::ACCESS_ABSTAIN"))) {
                                // line 733
                                yield "                                                                    ABSTAIN
                                                                ";
                            } elseif ((CoreExtension::getAttribute($this->env, $this->source,                             // line 734
$context["voter_detail"], "vote", [], "array", false, false, false, 734) == Twig\Extension\CoreExtension::constant("Symfony\\Component\\Security\\Core\\Authorization\\Voter\\VoterInterface::ACCESS_DENIED"))) {
                                // line 735
                                yield "                                                                    DENIED
                                                                ";
                            } else {
                                // line 737
                                yield "                                                                    unknown (";
                                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["voter_detail"], "vote", [], "array", false, false, false, 737), "html", null, true);
                                yield ")
                                                                ";
                            }
                            // line 739
                            yield "                                                                ";
                            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["voter_detail"], "reasons", [], "array", false, false, false, 739))) {
                                // line 740
                                yield "                                                                    ";
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["voter_detail"], "reasons", [], "array", false, false, false, 740));
                                foreach ($context['_seq'] as $context["_key"] => $context["voter_reason"]) {
                                    // line 741
                                    yield "                                                                        <br>";
                                    yield (string) $this->escaper->escape($context["voter_reason"], "html", null, true);
                                    yield "
                                                                    ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['voter_reason'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent);
                                $context += $_parent;
                                // line 743
                                yield "                                                                ";
                            }
                            // line 744
                            yield "                                                            </td>
                                                        </tr>
                                                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['voter_detail'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                        // line 747
                        yield "                                                    </tbody>
                                                </table>
                                            </div>
                                            <a class=\"btn btn-link text-small sf-toggle\" data-toggle-selector=\"#";
                        // line 750
                        yield (string) $this->escaper->escape((isset($context["voter_details_id"]) || array_key_exists("voter_details_id", $context) ? $context["voter_details_id"] : (function () { throw new RuntimeError('Variable "voter_details_id" does not exist.', 750, $this->source); })()), "html", null, true);
                        yield "\" data-toggle-alt-content=\"Hide voter details\">Show voter details</a>
                                        ";
                    }
                    // line 752
                    yield "                                        </td>
                                    </tr>
                                ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['decision'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 755
                yield "                            </tbody>
                        </table>
                    </div>
                ";
            }
            // line 759
            yield "            </div>
        </div>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "post_form" => new \Twig\TwigMacro("post_form", function ($form = null, $label = null, ...$varargs): string|Markup {
                // line 764
                $macros = $this->macros;
                $context = [
                    "form" => $form,
                    "label" => $label,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "post_form"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "post_form"));

                    // line 765
                    yield "    <form class=\"sf-toolbar-action-form\" method=\"post\" action=\"";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 765, $this->source); })()), "action", [], "any", false, false, false, 765), "html", null, true);
                    yield "\">";
                    // line 766
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 766, $this->source); })()), "fields", [], "any", false, false, false, 766));
                    foreach ($context['_seq'] as $context["name"] => $context["value"]) {
                        // line 767
                        yield "            <input type=\"hidden\" name=\"";
                        yield (string) $this->escaper->escape($context["name"], "html", null, true);
                        yield "\" value=\"";
                        yield (string) $this->escaper->escape($context["value"], "html", null, true);
                        yield "\"";
                        // line 768
                        if (($context["name"] == CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 768, $this->source); })()), "csrf_field", [], "any", false, false, false, 768))) {
                            // line 769
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "csrf_field_attr", [], "any", true, true, false, 769)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 769, $this->source); })()), "csrf_field_attr", [], "any", false, false, false, 769), [])) : ([])));
                            foreach ($context['_seq'] as $context["attr"] => $context["attr_value"]) {
                                // line 770
                                if ((!CoreExtension::inFilter($context["attr"], ["type", "name", "value"]) &&  !($context["attr_value"] === false))) {
                                    yield " ";
                                    yield (string) $this->escaper->escape($context["attr"], "html", null, true);
                                    yield "=\"";
                                    yield (string) ((($context["attr_value"] === true)) ? ($this->escaper->escape($context["attr"], "html", null, true)) : ($this->escaper->escape($context["attr_value"], "html", null, true)));
                                    yield "\"";
                                }
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['attr'], $context['attr_value'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent);
                            $context += $_parent;
                        }
                        // line 772
                        yield ">";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['name'], $context['value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 774
                    yield "        <button type=\"submit\">";
                    yield (string) $this->escaper->escape((isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 774, $this->source); })()), "html", null, true);
                    yield "</button>
    </form>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["form" => false, "label" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Security/Collector/security.html.twig";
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
        return array (  1702 => 774,  1695 => 772,  1681 => 770,  1677 => 769,  1675 => 768,  1669 => 767,  1665 => 766,  1661 => 765,  1644 => 764,  1626 => 759,  1620 => 755,  1603 => 752,  1598 => 750,  1593 => 747,  1584 => 744,  1581 => 743,  1571 => 741,  1566 => 740,  1563 => 739,  1557 => 737,  1553 => 735,  1551 => 734,  1548 => 733,  1546 => 732,  1543 => 731,  1541 => 730,  1538 => 729,  1532 => 727,  1530 => 726,  1526 => 725,  1523 => 724,  1519 => 723,  1512 => 720,  1509 => 719,  1507 => 718,  1499 => 713,  1496 => 712,  1490 => 710,  1487 => 709,  1481 => 707,  1475 => 705,  1473 => 704,  1468 => 703,  1465 => 702,  1462 => 701,  1460 => 700,  1456 => 698,  1452 => 696,  1448 => 694,  1446 => 693,  1443 => 692,  1440 => 691,  1438 => 690,  1433 => 688,  1430 => 687,  1413 => 686,  1393 => 668,  1390 => 667,  1385 => 664,  1367 => 661,  1363 => 660,  1360 => 659,  1343 => 658,  1326 => 644,  1322 => 642,  1320 => 641,  1314 => 638,  1309 => 635,  1303 => 631,  1299 => 629,  1289 => 625,  1285 => 623,  1279 => 620,  1275 => 618,  1272 => 617,  1267 => 614,  1257 => 611,  1252 => 610,  1248 => 609,  1243 => 606,  1240 => 605,  1234 => 602,  1230 => 600,  1228 => 599,  1223 => 597,  1216 => 593,  1207 => 586,  1201 => 582,  1199 => 581,  1196 => 580,  1190 => 578,  1188 => 577,  1184 => 575,  1182 => 574,  1178 => 573,  1172 => 570,  1167 => 568,  1157 => 564,  1154 => 563,  1151 => 562,  1148 => 561,  1145 => 560,  1142 => 559,  1139 => 558,  1137 => 557,  1131 => 554,  1127 => 553,  1124 => 552,  1120 => 551,  1107 => 540,  1105 => 539,  1099 => 536,  1094 => 533,  1090 => 531,  1075 => 530,  1071 => 528,  1069 => 527,  1063 => 524,  1059 => 523,  1055 => 522,  1051 => 520,  1048 => 519,  1046 => 518,  1043 => 517,  1039 => 515,  1036 => 514,  1033 => 513,  1015 => 512,  1013 => 511,  1002 => 502,  996 => 498,  994 => 497,  988 => 494,  983 => 491,  979 => 489,  975 => 487,  956 => 485,  939 => 484,  935 => 483,  932 => 482,  930 => 481,  926 => 479,  922 => 477,  920 => 476,  917 => 475,  914 => 474,  911 => 473,  907 => 471,  896 => 469,  894 => 468,  890 => 466,  887 => 465,  876 => 462,  873 => 461,  871 => 460,  866 => 457,  860 => 454,  856 => 452,  854 => 451,  851 => 450,  841 => 443,  832 => 437,  826 => 434,  816 => 427,  753 => 367,  750 => 366,  748 => 365,  743 => 362,  739 => 360,  737 => 359,  732 => 357,  717 => 344,  710 => 339,  708 => 338,  705 => 337,  701 => 335,  699 => 334,  692 => 330,  684 => 325,  680 => 323,  678 => 322,  671 => 318,  666 => 315,  663 => 314,  655 => 309,  648 => 305,  641 => 301,  634 => 297,  627 => 293,  620 => 289,  613 => 285,  600 => 274,  598 => 273,  590 => 268,  583 => 264,  576 => 260,  572 => 258,  570 => 257,  564 => 254,  561 => 253,  559 => 252,  556 => 251,  543 => 250,  528 => 245,  523 => 244,  510 => 243,  496 => 239,  493 => 238,  488 => 236,  482 => 232,  479 => 231,  474 => 228,  471 => 227,  465 => 225,  459 => 223,  456 => 222,  453 => 221,  447 => 219,  441 => 217,  439 => 216,  434 => 213,  432 => 212,  429 => 211,  423 => 208,  419 => 206,  417 => 205,  414 => 204,  407 => 199,  401 => 196,  396 => 193,  391 => 190,  388 => 189,  382 => 186,  378 => 185,  375 => 184,  373 => 183,  368 => 182,  365 => 181,  361 => 179,  359 => 178,  354 => 175,  352 => 174,  347 => 171,  341 => 168,  337 => 167,  334 => 166,  332 => 165,  327 => 164,  325 => 163,  314 => 157,  306 => 152,  302 => 150,  299 => 149,  297 => 148,  293 => 146,  286 => 142,  281 => 139,  278 => 138,  276 => 137,  273 => 136,  267 => 134,  262 => 133,  259 => 132,  256 => 131,  243 => 130,  108 => 6,  95 => 5,  72 => 3,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@WebProfiler/Profiler/layout.html.twig\x27 %}

{% block page_title \x27Security\x27 %}

{% block head %}
    {{ parent() }}

    <style>
        #collector-content .decision-log .voter_result td {
            border-top-width: 1px;
            border-bottom-width: 0;
            padding-bottom: 0;
        }

        #collector-content .decision-log .voter_details td {
            border-top-width: 0;
            border-bottom-width: 1px;
            padding-bottom: 0;
        }

        #collector-content .decision-log .voter_details table {
            border: 0;
            margin: 0;
            box-shadow: unset;
        }

        #collector-content .decision-log .voter_details table td {
            border: 0;
            padding: 0 0 8px 0;
        }

        #collector-content .authenticator-name {
            align-items: center;
            display: flex;
            gap: 16px;
        }

        #collector-content .authenticators .toggle-button {
            margin-left: auto;
        }
        #collector-content .authenticators .sf-toggle-on .toggle-button {
            transform: rotate(180deg);
        }
        #collector-content .authenticators .toggle-button svg {
            display: block;
        }

        #collector-content .authenticators th,
        #collector-content .authenticators td {
            vertical-align: baseline;
        }
        #collector-content .authenticators th,
        #collector-content .authenticators td {
            vertical-align: baseline;
        }

        #collector-content .authenticators .label {
            display: block;
            text-align: center;
        }

        #collector-content .authenticator-data {
            box-shadow: none;
            margin: 0;
        }

        #collector-content .authenticator-data tr:first-child th,
        #collector-content .authenticator-data tr:first-child td {
            border-top: 0;
        }

        #collector-content .authenticators .badge {
            color: var(--white);
            display: inline-block;
            margin: 4px 0;
        }
        #collector-content .authenticators .badge.badge-resolved {
            background-color: var(--green-500);
        }
        #collector-content .authenticators .badge.badge-not_resolved {
            background-color: var(--yellow-500);
        }

        #collector-content .roles-diagram {
            position: relative;
        }
        #collector-content .roles-diagram .sf-mermaid {
            margin: 0;
        }
        #collector-content .roles-diagram .btn-zoom {
            position: absolute;
            right: 0;
            top: 0;
        }
        #roles-diagram-dialog {
            background: var(--page-background);
            border: 1px solid var(--table-border-color);
            border-radius: 6px;
            box-shadow: var(--shadow);
            box-sizing: border-box;
            height: calc(100vh - 40px);
            max-height: none;
            max-width: none;
            overflow: hidden;
            padding: 0;
            width: calc(100vw - 40px);
        }
        #roles-diagram-dialog::backdrop {
            background: rgba(0, 0, 0, 0.6);
        }
        #roles-diagram-dialog .dialog-content {
            box-sizing: border-box;
            display: flex;
            height: 100%;
            overflow: auto;
            padding: 20px;
        }
        #roles-diagram-dialog .dialog-content svg {
            flex-shrink: 0;
            margin: auto;
        }
        #roles-diagram-dialog .btn-close {
            position: absolute;
            right: 10px;
            top: 10px;
        }
    </style>
{% endblock %}

{% block toolbar %}
    {% if collector.firewall %}
        {% set icon %}
            {{ source(\x27@Security/Collector/icon.svg\x27) }}
            <span class=\"sf-toolbar-value\">{{ collector.user|default(\x27n/a\x27) }}</span>
        {% endset %}

        {% set text %}
            {% if collector.impersonated %}
                <div class=\"sf-toolbar-info-group\">
                    <div class=\"sf-toolbar-info-piece\">
                        <b>Impersonator</b>
                        <span>{{ collector.impersonatorUser }}</span>
                    </div>
                </div>
            {% endif %}

            <div class=\"sf-toolbar-info-group\">
                {% if collector.enabled %}
                    {% if collector.token %}
                        <div class=\"sf-toolbar-info-piece\">
                            <b>Logged in as</b>
                            <span>{{ collector.user }}</span>
                        </div>

                        <div class=\"sf-toolbar-info-piece\">
                            <b>Authenticated</b>
                            <span class=\"sf-toolbar-status sf-toolbar-status-{{ collector.authenticated ? \x27green\x27 : \x27yellow\x27 }}\">{{ collector.authenticated ? \x27Yes\x27 : \x27No\x27 }}</span>
                        </div>

                        <div class=\"sf-toolbar-info-piece\">
                            <b>Roles</b>
                            <span>
                                {% set remainingRoles = collector.roles|slice(1) %}
                                {{ collector.roles|first }}
                                {% if remainingRoles is not empty %}
                                    +
                                    <abbr title=\"{{ remainingRoles|join(\x27, \x27) }}\">
                                        {{ remainingRoles|length }} more
                                    </abbr>
                                {% endif %}
                            </span>
                        </div>

                        {% if collector.supportsRoleHierarchy %}
                            <div class=\"sf-toolbar-info-piece\">
                                <b>Inherited Roles</b>
                                <span>
                                    {% if collector.inheritedRoles is empty %}
                                        none
                                    {% else %}
                                        {% set remainingRoles = collector.inheritedRoles|slice(1) %}
                                        {{ collector.inheritedRoles|first }}
                                        {% if remainingRoles is not empty %}
                                            +
                                            <abbr title=\"{{ remainingRoles|join(\x27, \x27) }}\">
                                                {{ remainingRoles|length }} more
                                            </abbr>
                                        {% endif %}
                                    {% endif %}
                                </span>
                            </div>
                        {% endif %}

                        <div class=\"sf-toolbar-info-piece\">
                            <b>Token class</b>
                            <span>{{ collector.tokenClass|abbr_class }}</span>
                        </div>
                    {% else %}
                        <div class=\"sf-toolbar-info-piece\">
                            <b>Authenticated</b>
                            <span class=\"sf-toolbar-status sf-toolbar-status-yellow\">No</span>
                        </div>
                    {% endif %}

                    {% if collector.firewall %}
                        <div class=\"sf-toolbar-info-piece\">
                            <b>Firewall name</b>
                            <span>{{ collector.firewall.name }}</span>
                        </div>
                    {% endif %}

                    {% if collector.token and collector.logoutUrl %}
                        <div class=\"sf-toolbar-info-piece\">
                            <b>Actions</b>
                            <span>
                                {% if collector.logoutForm %}
                                    {{ _self.post_form(collector.logoutForm, \x27Logout\x27) }}
                                {% else %}
                                    <a href=\"{{ collector.logoutUrl }}\">Logout</a>
                                {% endif %}
                                {% if collector.impersonated and collector.impersonationExitPath %}
                                    {% if collector.impersonationExitForm %}
                                        | {{ _self.post_form(collector.impersonationExitForm, \x27Exit impersonation\x27) }}
                                    {% else %}
                                        | <a href=\"{{ collector.impersonationExitPath }}\">Exit impersonation</a>
                                    {% endif %}
                                {% endif %}
                            </span>
                        </div>
                    {% endif %}
                {% else %}
                    <div class=\"sf-toolbar-info-piece\">
                        <span>The security is disabled.</span>
                    </div>
                {% endif %}
            </div>
        {% endset %}

        {{ include(\x27@WebProfiler/Profiler/toolbar_item.html.twig\x27, {link: profiler_url}) }}
    {% endif %}
{% endblock %}

{% block menu %}
    <span class=\"label {{ not collector.firewall or not collector.firewall.security_enabled ? \x27disabled\x27 }}\">
        <span class=\"icon\" aria-hidden=\"true\">{{ source(\x27@Security/Collector/icon.svg\x27) }}</span>
        <strong>Security</strong>
    </span>
{% endblock %}

{% block panel %}
    <h2>Security</h2>
    {% if collector.enabled %}
        <div class=\"sf-tabs\">
            <div class=\"tab {{ (not collector.firewall or collector.firewall.security_enabled is empty) ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Firewall</h3>
                <div class=\"tab-content\">
                    {% if collector.firewall %}
                        <div class=\"metrics\">
                            <div class=\"metric\">
                                <span class=\"value\">{{ collector.firewall.name }}</span>
                                <span class=\"label\">Name</span>
                            </div>
                            <div class=\"metric\">
                                <span class=\"value\">{{ source(\x27@WebProfiler/Icon/\x27 ~ (collector.firewall.security_enabled ? \x27yes\x27 : \x27no\x27) ~ \x27.svg\x27) }}</span>
                                <span class=\"label\">Security enabled</span>
                            </div>
                            <div class=\"metric\">
                                <span class=\"value\">{{ source(\x27@WebProfiler/Icon/\x27 ~ (collector.firewall.stateless ? \x27yes\x27 : \x27no\x27) ~ \x27.svg\x27) }}</span>
                                <span class=\"label\">Stateless</span>
                            </div>
                        </div>

                        {% if collector.firewall.security_enabled %}
                            <h4>Configuration</h4>
                            <table>
                                <thead>
                                    <tr>
                                        <th scope=\"col\" class=\"key\">Key</th>
                                        <th scope=\"col\">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>provider</th>
                                        <td>{{ collector.firewall.provider ?: \x27(none)\x27 }}</td>
                                    </tr>
                                    <tr>
                                        <th>context</th>
                                        <td>{{ collector.firewall.context ?: \x27(none)\x27 }}</td>
                                    </tr>
                                    <tr>
                                        <th>entry_point</th>
                                        <td>{{ collector.firewall.entry_point ?: \x27(none)\x27 }}</td>
                                    </tr>
                                    <tr>
                                        <th>user_checker</th>
                                        <td>{{ collector.firewall.user_checker ?: \x27(none)\x27 }}</td>
                                    </tr>
                                    <tr>
                                        <th>access_denied_handler</th>
                                        <td>{{ collector.firewall.access_denied_handler ?: \x27(none)\x27 }}</td>
                                    </tr>
                                    <tr>
                                        <th>access_denied_url</th>
                                        <td>{{ collector.firewall.access_denied_url ?: \x27(none)\x27 }}</td>
                                    </tr>
                                    <tr>
                                        <th>authenticators</th>
                                        <td>{{ collector.firewall.authenticators is empty ? \x27(none)\x27 : profiler_dump(collector.firewall.authenticators, maxDepth: 1) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        {% endif %}
                    {% endif %}
                </div>
            </div>

            <div class=\"tab {{ collector.token or collector.deauthentication ? \x27active\x27 : (collector.deauthProfileToken ? \x27\x27 : \x27disabled\x27) }}\">
                <h3 class=\"tab-title\">Token</h3>

                <div class=\"tab-content\">
                    {% if collector.token %}
                        <div class=\"metrics\">
                            <div class=\"metric\">
                                <span class=\"value\">{{ collector.user }}</span>
                                <span class=\"label\">Username</span>
                            </div>

                            <div class=\"metric\">
                                <span class=\"value\">{{ source(\x27@WebProfiler/Icon/\x27 ~ (collector.authenticated ? \x27yes\x27 : \x27no\x27) ~ \x27.svg\x27) }}</span>
                                <span class=\"label\">Authenticated</span>
                            </div>

                            {% if collector.authProfileToken %}
                                <div class=\"metric\">
                                    <span class=\"value\">
                                        <a href=\"{{ path(\x27_profiler\x27, {token: collector.authProfileToken, panel: \x27security\x27}) }}\">
                                            {{- collector.authProfileToken -}}
                                        </a>
                                    </span>
                                    <span class=\"label\">From</span>
                                </div>
                            {% endif %}
                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th scope=\"col\" class=\"key\">Property</th>
                                    <th scope=\"col\">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>Roles</th>
                                    <td>
                                        {{ collector.roles is empty ? \x27none\x27 : profiler_dump(collector.roles, maxDepth: 1) }}

                                        {% if not collector.authenticated and collector.roles is empty %}
                                            <p class=\"help\">User is not authenticated probably because they have no roles.</p>
                                        {% endif %}
                                    </td>
                                </tr>

                                {% if collector.supportsRoleHierarchy and collector.rolesDiagram is not empty %}
                                <script>
                                    {{ source(\x27@WebProfiler/Script/Mermaid/mermaid-flowchart-v2.min.js\x27) }}
                                    const isDarkMode = document.querySelector(\x27body\x27).classList.contains(\x27theme-dark\x27);
                                    mermaid.initialize({
                                        flowchart: {
                                            useMaxWidth: true,
                                        },
                                        securityLevel: \x27loose\x27,
                                        theme: \x27base\x27,
                                        themeVariables: {
                                            darkMode: isDarkMode,
                                            fontFamily: \x27var(--font-family-system)\x27,
                                            fontSize: \x27var(--font-size-body)\x27,
                                            // the properties below don\x27t support CSS variables
                                            primaryColor: isDarkMode ? \x27lightsteelblue\x27 : \x27aliceblue\x27,
                                            primaryTextColor: isDarkMode ? \x27#000\x27 : \x27#000\x27,
                                            primaryBorderColor: isDarkMode ? \x27steelblue\x27 : \x27lightsteelblue\x27,
                                            lineColor: isDarkMode ? \x27#939393\x27 : \x27#d4d4d4\x27,
                                            secondaryColor: isDarkMode ? \x27lightyellow\x27 : \x27lightyellow\x27,
                                            tertiaryColor: isDarkMode ? \x27lightSalmon\x27 : \x27lightSalmon\x27,
                                        }
                                    });
                                    // Mermaid cannot compute the size of the diagram while its tab is hidden,
                                    // so the diagram is rendered only when the tab is displayed
                                    document.addEventListener(\x27DOMContentLoaded\x27, () => {
                                        const mEl = document.querySelector(\x27.sf-mermaid\x27);
                                        const tab = mEl.closest(\x27.tab\x27);
                                        const observer = new MutationObserver(() => {
                                            if (!tab.classList.contains(\x27block\x27)) {
                                                return;
                                            }
                                            observer.disconnect();
                                            mermaid.run({
                                                nodes: [mEl],
                                            });
                                        });
                                        observer.observe(tab, { attributeFilter: [\x27class\x27] });

                                        const dialog = document.getElementById(\x27roles-diagram-dialog\x27);
                                        document.querySelector(\x27.roles-diagram .btn-zoom\x27).addEventListener(\x27click\x27, () => {
                                            const diagram = mEl.querySelector(\x27svg\x27);
                                            if (!diagram) {
                                                return;
                                            }

                                            // the inline diagram is scaled down to fit the panel; the dialog shows it at its natural size
                                            const fullSizeDiagram = diagram.cloneNode(true);
                                            const [, , width, height] = diagram.getAttribute(\x27viewBox\x27).split(\x27 \x27);
                                            fullSizeDiagram.style.maxWidth = \x27none\x27;
                                            fullSizeDiagram.setAttribute(\x27width\x27, width);
                                            fullSizeDiagram.setAttribute(\x27height\x27, height);

                                            dialog.querySelector(\x27.dialog-content\x27).replaceChildren(fullSizeDiagram);
                                            dialog.showModal();
                                        });
                                        dialog.querySelector(\x27.btn-close\x27).addEventListener(\x27click\x27, () => dialog.close());
                                        dialog.addEventListener(\x27click\x27, (e) => e.target === dialog && dialog.close());
                                    });
                                </script>
                                <tr>
                                    <th>Inherited Roles</th>
                                    <td>{{ collector.inheritedRoles is empty ? \x27none\x27 : profiler_dump(collector.inheritedRoles, maxDepth: 1) }}</td>
                                </tr>
                                <tr>
                                    <th>Available Roles</th>
                                    <td>
                                        <div class=\"roles-diagram\">
                                            <button type=\"button\" class=\"btn btn-sm btn-zoom\" title=\"View the diagram in full size\">
                                                {{ source(\x27@WebProfiler/Icon/search.svg\x27) }}
                                            </button>
                                            <pre class=\"sf-mermaid\">
                                                {{ collector.rolesDiagram }}
                                            </pre>
                                        </div>

                                        <dialog id=\"roles-diagram-dialog\" aria-label=\"Role hierarchy diagram\">
                                            <button type=\"button\" class=\"btn btn-sm btn-close\" title=\"Close\">
                                                {{ source(\x27@WebProfiler/Icon/close.svg\x27) }}
                                            </button>
                                            <div class=\"dialog-content\"></div>
                                        </dialog>
                                    </td>
                                </tr>
                                {% endif %}

                                {% if collector.token %}
                                <tr>
                                    <th>Token</th>
                                    <td>{{ profiler_dump(collector.token) }}</td>
                                </tr>
                                {% endif %}
                            </tbody>
                        </table>

                        {% if collector.deauthentication %}
                            <p class=\"help\">
                                <strong>{{ collector.deauthentication.user }}</strong> was deauthenticated during this request{% if collector.deauthentication.reason %} because {{ collector.deauthentication.reason }}{% endif %}, before the current token was set.
                            </p>
                        {% endif %}
                    {% elseif collector.enabled %}
                        <div class=\"empty\">
                            <p>
                                {% if collector.deauthentication %}
                                    <strong>{{ collector.deauthentication.user }}</strong> has been deauthenticated{% if collector.deauthentication.reason %} because {{ collector.deauthentication.reason }}{% endif %}.
                                {% else %}
                                    There is no security token.
                                {% endif %}
                                {% if collector.deauthProfileToken %}
                                    It was removed in
                                    <a href=\"{{ path(\x27_profiler\x27, {token: collector.deauthProfileToken, panel: \x27security\x27}) }}\">
                                        {{- collector.deauthProfileToken -}}
                                    </a>.
                                {% endif %}
                            </p>

                            {% if collector.deauthentication and collector.deauthentication.providers is not empty %}
                                <p class=\"help\">
                                    User provider{{ collector.deauthentication.providers|length > 1 ? \x27s\x27 }}:
                                    {% for providerClass in collector.deauthentication.providers %}
                                        {{ providerClass|abbr_class }}{{ not loop.last ? \x27, \x27 }}
                                    {% endfor %}
                                </p>
                            {% endif %}
                        </div>
                    {% endif %}
                </div>
            </div>

            <div class=\"tab {{ collector.listeners|default([]) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Listeners</h3>
                <div class=\"tab-content\">
                    {% if collector.listeners|default([]) is empty %}
                        <div class=\"empty\">
                            <p>No security listeners have been recorded. Check that debugging is enabled in the kernel.</p>
                        </div>
                    {% else %}
                        <table>
                            <thead>
                            <tr>
                                <th>Listener</th>
                                <th>Duration</th>
                                <th>Response</th>
                            </tr>
                            </thead>

                            {% set previous_event = (collector.listeners|first) %}
                            {% for listener in collector.listeners %}
                                {% if loop.first or listener != previous_event %}
                                    {% if not loop.first %}
                                        </tbody>
                                    {% endif %}
                                    <tbody>
                                    {% set previous_event = listener %}
                                {% endif %}

                                <tr>
                                    <td class=\"font-normal\">{{ profiler_dump(listener.stub) }}</td>
                                    <td class=\"no-wrap\">{{ listener.time is null ? \x27(none)\x27 : \x27%0.2f ms\x27|format(listener.time * 1000) }}</td>
                                    <td class=\"font-normal\">{{ listener.response ? profiler_dump(listener.response) : \x27(none)\x27 }}</td>
                                </tr>

                                {% if loop.last %}
                                    </tbody>
                                {% endif %}
                            {% endfor %}
                        </table>
                    {% endif %}
                </div>
            </div>

            <div class=\"tab {{ collector.authenticators|default([]) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Authenticators</h3>
                <div class=\"tab-content\">
                    {% if collector.authenticators|default([]) is not empty %}
                        <table class=\"authenticators\">
                            <colgroup>
                                <col>
                                <col style=\"width: 100%\">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope=\"col\">Status</th>
                                <th scope=\"col\">Authenticator</th>
                            </tr>
                            </thead>
                            {% for i, authenticator in collector.authenticators %}
                                <tr class=\"sf-toggle\"
                                    data-toggle-selector=\"#authenticator-{{ i }}\"
                                    data-toggle-initial=\"{{ authenticator.authenticated is not null ? \x27display\x27 }}\"
                                >
                                    <td class=\"font-normal text-small\">
                                        {% if authenticator.authenticated %}
                                            {% set status_text, label_status = \x27success\x27, \x27success\x27 %}
                                        {% elseif authenticator.authenticated is null %}
                                            {% set status_text, label_status = \x27skipped\x27, false %}
                                        {% else %}
                                            {% set status_text, label_status = \x27failure\x27, \x27error\x27 %}
                                        {% endif %}
                                        <span class=\"label {{ label_status ? \x27status-\x27 ~ label_status }}\">{{ status_text }}</span>
                                    </td>
                                    <td>
                                        <span class=\"authenticator-name\">
                                            {{ profiler_dump(authenticator.stub) }}
                                            <button class=\"btn btn-link toggle-button\" type=\"button\">
                                                {{ source(\x27@WebProfiler/Icon/chevron-down.svg\x27) }}
                                            </button>
                                        </span>
                                        <div id=\"authenticator-{{ i }}\" class=\"font-normal\">
                                            {% if authenticator.supports is same as(false) %}
                                                <div class=\"empty\">
                                                    <p>This authenticator did not support the request.</p>
                                                    {% if authenticator.unsupportedReasons is defined and authenticator.unsupportedReasons|length %}
                                                        <p>Reason: {{ authenticator.unsupportedReasons|join(\x27, \x27) }}</p>
                                                    {% endif %}
                                                </div>
                                            {% elseif authenticator.authenticated is null %}
                                                <div class=\"empty\">
                                                    <p>An authenticator ran before this one.</p>
                                                </div>
                                            {% else %}
                                                <table class=\"authenticator-data\">
                                                    <colgroup>
                                                        <col>
                                                        <col style=\"width: 100%\">
                                                    </colgroup>
                                                    <tr>
                                                        <th scope=\"row\">Lazy</th>
                                                        <td>{{ authenticator.supports is null ? \x27yes\x27 : \x27no\x27 }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope=\"row\">Duration</th>
                                                        <td>{{ \x27%0.2f ms\x27|format(authenticator.duration * 1000) }}</td>
                                                    </tr>
                                                    {% if authenticator.passport %}
                                                        <tr>
                                                            <th scope=\"row\">Passport</th>
                                                            <td>{{ profiler_dump(authenticator.passport) }}</td>
                                                        </tr>
                                                    {% endif %}
                                                    {% if authenticator.badges %}
                                                        <tr>
                                                            <th scope=\"row\">Badges</th>
                                                            <td>
                                                                {% for badge in authenticator.badges %}
                                                                    <span class=\"badge badge-{{ badge.resolved ? \x27resolved\x27 : \x27not_resolved\x27 }}\">
                                                                        {{ badge.stub|abbr_class }}
                                                                    </span>
                                                                {% endfor %}
                                                            </td>
                                                        </tr>
                                                    {% endif %}
                                                    {% if authenticator.exception %}
                                                        <tr>
                                                            <th scope=\"row\">Exception</th>
                                                            <td>{{ profiler_dump(authenticator.exception) }}</td>
                                                        </tr>
                                                    {% endif %}
                                                </table>
                                            {% endif %}
                                        </div>
                                    </td>
                                </tr>
                            {% endfor %}
                        </table>
                    {% else %}
                        <div class=\"empty\">
                            <p>No authenticators have been recorded. Check previous profiles on your authentication endpoint.</p>
                        </div>
                    {% endif %}
                </div>
            </div>

            <div class=\"tab {{ collector.accessDecisionLog|default([]) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Access Decision</h3>
                <div class=\"tab-content\">
                    {% if collector.voters|default([]) is not empty %}
                        <div class=\"metrics\">
                            <div class=\"metric\">
                                <span class=\"value\">{{ collector.voterStrategy|default(\x27unknown\x27) }}</span>
                                <span class=\"label\">Strategy</span>
                            </div>
                        </div>

                        <table class=\"voters\">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Voter class</th>
                                </tr>
                            </thead>

                            <tbody>
                                {% for voter in collector.voters %}
                                    <tr>
                                        <td class=\"font-normal text-small text-muted nowrap\">{{ loop.index }}</td>
                                        <td class=\"font-normal\">{{ profiler_dump(voter) }}</td>
                                    </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    {% endif %}
                    {% if collector.accessDecisionLog|default([]) is not empty %}
                        <h2>Access decision log</h2>

                        <table class=\"decision-log\">
                            <col style=\"width: 30px\">
                            <col style=\"width: 120px\">
                            <col style=\"width: 25%\">
                            <col style=\"width: 60%\">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Result</th>
                                    <th>Attributes</th>
                                    <th>Object</th>
                                </tr>
                            </thead>

                            <tbody>
                                {% for decision in collector.accessDecisionLog %}
                                    <tr class=\"voter_result\">
                                        <td class=\"font-normal text-small text-muted nowrap\">{{ loop.index }}</td>
                                        <td class=\"font-normal\">
                                            {% set result = decision.result ?? null %}
                                            {% if result is same as(true) %}
                                                <span class=\"label status-success same-width\">GRANTED</span>
                                            {% elseif result is same as(false) %}
                                                <span class=\"label status-error same-width\">DENIED</span>
                                            {% else %}
                                                <span class=\"label status-warning same-width\">ERROR</span>
                                            {% endif %}
                                        </td>
                                        <td>
                                            {% if decision.attributes|length == 1 %}
                                                {% set attribute = decision.attributes|first %}
                                                {% if attribute.expression is defined %}
                                                    Expression: <pre><code>{{ attribute.expression }}</code></pre>
                                                {% elseif attribute.type == \x27string\x27 %}
                                                    {{ attribute }}
                                                {% else %}
                                                     {{ profiler_dump(attribute) }}
                                                {% endif %}
                                            {% else %}
                                                {{ profiler_dump(decision.attributes) }}
                                            {% endif %}
                                        </td>
                                        <td>{{ profiler_dump(decision.seek(\x27object\x27)) }}</td>
                                    </tr>
                                    <tr class=\"voter_details\">
                                        <td></td>
                                        <td colspan=\"3\">
                                        {% if decision.voter_details is not empty %}
                                            {% set voter_details_id = \x27voter-details-\x27 ~ loop.index %}
                                            <div id=\"{{ voter_details_id }}\" class=\"sf-toggle-content sf-toggle-hidden\">
                                                <table>
                                                   <tbody>
                                                    {% for voter_detail in decision.voter_details %}
                                                        <tr>
                                                            <td class=\"font-normal\">{{ profiler_dump(voter_detail[\x27class\x27]) }}</td>
                                                            {% if collector.voterStrategy == \x27unanimous\x27 %}
                                                            <td class=\"font-normal text-small\">attribute {{ voter_detail[\x27attributes\x27][0] }}</td>
                                                            {% endif %}
                                                            <td class=\"font-normal text-small\">
                                                                {% if voter_detail[\x27vote\x27] == constant(\x27Symfony\\\\Component\\\\Security\\\\Core\\\\Authorization\\\\Voter\\\\VoterInterface::ACCESS_GRANTED\x27) %}
                                                                    GRANTED
                                                                {% elseif voter_detail[\x27vote\x27] == constant(\x27Symfony\\\\Component\\\\Security\\\\Core\\\\Authorization\\\\Voter\\\\VoterInterface::ACCESS_ABSTAIN\x27) %}
                                                                    ABSTAIN
                                                                {% elseif voter_detail[\x27vote\x27] == constant(\x27Symfony\\\\Component\\\\Security\\\\Core\\\\Authorization\\\\Voter\\\\VoterInterface::ACCESS_DENIED\x27) %}
                                                                    DENIED
                                                                {% else %}
                                                                    unknown ({{ voter_detail[\x27vote\x27] }})
                                                                {% endif %}
                                                                {% if voter_detail[\x27reasons\x27] is not empty %}
                                                                    {% for voter_reason in voter_detail[\x27reasons\x27] %}
                                                                        <br>{{ voter_reason }}
                                                                    {% endfor %}
                                                                {% endif %}
                                                            </td>
                                                        </tr>
                                                    {% endfor %}
                                                    </tbody>
                                                </table>
                                            </div>
                                            <a class=\"btn btn-link text-small sf-toggle\" data-toggle-selector=\"#{{ voter_details_id }}\" data-toggle-alt-content=\"Hide voter details\">Show voter details</a>
                                        {% endif %}
                                        </td>
                                    </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                {% endif %}
            </div>
        </div>
    {% endif %}
{% endblock %}

{% macro post_form(form, label) %}
    <form class=\"sf-toolbar-action-form\" method=\"post\" action=\"{{ form.action }}\">
        {%- for name, value in form.fields %}
            <input type=\"hidden\" name=\"{{ name }}\" value=\"{{ value }}\"
                {%- if name == form.csrf_field %}
                    {%- for attr, attr_value in form.csrf_field_attr|default([]) %}
                        {%- if attr not in [\x27type\x27, \x27name\x27, \x27value\x27] and attr_value is not same as(false) %} {{ attr }}=\"{{ attr_value is same as(true) ? attr : attr_value }}\"{% endif %}
                    {%- endfor %}
                {%- endif %}>
        {%- endfor %}
        <button type=\"submit\">{{ label }}</button>
    </form>
{% endmacro %}
", "@Security/Collector/security.html.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\symfony\\security-bundle\\Resources\\views\\Collector\\security.html.twig");
    }
}
