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

/* @WebProfiler/Collector/form.html.twig */
class __TwigTemplate_8012ff6bd9a9fb218a4a49d660b47013 extends Template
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
            'toolbar' => [$this, 'block_toolbar'],
            'menu' => [$this, 'block_menu'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'javascripts' => [$this, 'block_javascripts'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Collector/form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Collector/form.html.twig"));

        $this->parent = $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "    ";
        if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 4, $this->source); })()), "data", [], "any", false, false, false, 4), "nb_errors", [], "any", false, false, false, 4) > 0) || (($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 4, $this->source); })()), "data", [], "any", false, false, false, 4), "forms", [], "any", false, false, false, 4))) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            // line 5
            yield "        ";
            $context["status_color"] = (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 5, $this->source); })()), "data", [], "any", false, false, false, 5), "nb_errors", [], "any", false, false, false, 5)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("red") : (""));
            // line 6
            yield "        ";
            $context["icon"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 7
                yield "            ";
                yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/form.svg");
                yield "
            <span class=\"sf-toolbar-value\">
                ";
                // line 9
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 9, $this->source); })()), "data", [], "any", false, false, false, 9), "nb_errors", [], "any", false, false, false, 9)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 9, $this->source); })()), "data", [], "any", false, false, false, 9), "nb_errors", [], "any", false, false, false, 9), "html", null, true)) : ($this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 9, $this->source); })()), "data", [], "any", false, false, false, 9), "forms", [], "any", false, false, false, 9)), "html", null, true)));
                yield "
            </span>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 12
            yield "
        ";
            // line 13
            $context["text"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 14
                yield "            <div class=\"sf-toolbar-info-piece\">
                <b>Number of forms</b>
                <span class=\"sf-toolbar-status\">";
                // line 16
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 16, $this->source); })()), "data", [], "any", false, false, false, 16), "forms", [], "any", false, false, false, 16)), "html", null, true);
                yield "</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Number of errors</b>
                <span class=\"sf-toolbar-status sf-toolbar-status-";
                // line 20
                yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 20, $this->source); })()), "data", [], "any", false, false, false, 20), "nb_errors", [], "any", false, false, false, 20) > 0)) ? ("red") : (""));
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 20, $this->source); })()), "data", [], "any", false, false, false, 20), "nb_errors", [], "any", false, false, false, 20), "html", null, true);
                yield "</span>
            </div>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 23
            yield "
        ";
            // line 24
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@WebProfiler/Profiler/toolbar_item.html.twig", ["link" => (isset($context["profiler_url"]) || array_key_exists("profiler_url", $context) ? $context["profiler_url"] : (function () { throw new RuntimeError('Variable "profiler_url" does not exist.', 24, $this->source); })()), "status" => (isset($context["status_color"]) || array_key_exists("status_color", $context) ? $context["status_color"] : (function () { throw new RuntimeError('Variable "status_color" does not exist.', 24, $this->source); })())]);
            yield "
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 28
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

        // line 29
        yield "    <span class=\"label label-status-";
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 29, $this->source); })()), "data", [], "any", false, false, false, 29), "nb_errors", [], "any", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("error") : (""));
        yield " ";
        yield (string) ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 29, $this->source); })()), "data", [], "any", false, false, false, 29), "forms", [], "any", false, false, false, 29))) ? ("disabled") : (""));
        yield "\">
        <span class=\"icon\" aria-hidden=\"true\">";
        // line 30
        yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/form.svg");
        yield "</span>
        <strong>Forms</strong>
        ";
        // line 32
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 32, $this->source); })()), "data", [], "any", false, false, false, 32), "nb_errors", [], "any", false, false, false, 32) > 0)) {
            // line 33
            yield "            <span class=\"count\">
                <span>";
            // line 34
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 34, $this->source); })()), "data", [], "any", false, false, false, 34), "nb_errors", [], "any", false, false, false, 34), "html", null, true);
            yield "</span>
            </span>
        ";
        }
        // line 37
        yield "    </span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 40
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 41
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "

    <style>
        .form-type-class {
            font-size: var(--font-size-body);
            display: flex;
            margin: 0 0 15px;
        }
        .form-type-class-label {
            margin-right: 4px;
        }
        .form-type-class pre.sf-dump {
            font-family: var(--font-family-system) !important;
            font-size: var(--font-size-body) !important;
            margin-left: 5px;
        }
        .form-type-class .sf-dump .sf-dump-str {
            color: var(--color-link) !important;
            text-decoration: underline;
        }
        .form-type-class .sf-dump .sf-dump-str:hover {
            text-decoration: none;
        }

        .sf-profiler-form-col-property { width: 180px; }

        .tree-wrapper { display: flex; gap: 0; }

        #tree-menu {
            padding-right: 10px;
            width: 220px;
        }
        #tree-menu ul {
            list-style: none;
            margin: 0;
            padding-left: 0;
        }
        #tree-menu li {
            margin: 0;
            padding: 0;
            width: 100%;
        }
        #tree-menu .empty {
            border: 0;
            box-shadow: none !important;
            padding: 0;
        }
        #tree-details-container {
            border-left: 1px solid var(--table-border-color);
            padding-left: 20px;
            flex: 1;
            min-width: 0;
        }
        .tree-details {
            padding-bottom: 40px;
        }
        .tree-details h3 {
            font-size: 18px;
            position: relative;
        }

        .toggle-icon {
            display: inline-block;
        }
        .closed .toggle-icon, .closed.toggle-icon {
        }

        .tree .tree-inner {
            cursor: pointer;
            padding: 5px 7px 5px 22px;
            position: relative;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
        }
        .tree .toggle-button {
            width: 16px;
            height: 16px;
            margin-left: -18px;
            display: inline-grid;
            place-content: center;
            background: none;
            border: none;
            transition: transform 200ms;
        }
        .tree .toggle-button.closed svg {
            transform: rotate(-90deg);
        }
        .tree .toggle-button svg {
            transform: rotate(0deg);
            width: 16px;
            height: 16px;
        }
        .tree .toggle-icon.empty {
            width: 5px;
            height: 5px;
            position: absolute;
            top: 50%;
            margin-top: -2px;
            margin-left: -13px;
        }
        .tree .tree-inner {
            border-radius: 4px;
        }
        .tree ul ul .tree-inner {
            padding-left: 32px;
        }
        .tree ul ul ul .tree-inner {
            padding-left: 48px;
        }
        .tree ul ul ul ul .tree-inner {
            padding-left: 64px;
        }
        .tree ul ul ul ul ul .tree-inner {
            padding-left: 72px;
        }
        .tree .tree-inner:hover {
            background: var(--gray-200);
        }
        .tree .tree-inner.active, .tree .tree-inner.active:hover {
            background: var(--tree-active-background);
            font-weight: bold;
        }
        .tree .tree-inner:focus-visible {
            outline: 1px solid var(--color-link);
            outline-offset: -1px;
        }
        .tree-details .toggle-icon {
            width: 16px;
            height: 16px;
            /* vertically center the button */
            position: absolute;
            top: 50%;
            margin-top: -9px;
            margin-left: 6px;
        }
        .badge-error {
            background: var(--background-error);
            color: var(--base-0, #FFF);
            padding: 1px 4px;
            font-size: 10px;
            font-weight: bold;
            vertical-align: middle;
        }
        .has-error {
            color: var(--color-error);
        }
        .errors h3 {
            color: var(--color-error);
        }
        .errors th {
            background: var(--background-error);
            color: var(--base-0, #FFF);
        }
        .errors .toggle-icon {
            background-color: var(--background-error);
        }
        h3 a, h3 a:hover, h3 a:focus {
            color: inherit;
            text-decoration: inherit;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 206
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 207
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "

    <script>
        window.addEventListener(\x27DOMContentLoaded\x27, () => {
            new SymfonyProfilerFormPanel();
        });

        class SymfonyProfilerFormPanel {
            #activeTreeItem;
            #activeTreePanel;
            #storage;
            #storageKey = \x27sf_toggle_data\x27;
            #togglerStates = {};

            constructor() {
                this.#storage = sessionStorage;
                this.#initTrees();
                this.#initTogglerButtons();
            }

            #initTrees() {
                const treeItems = document.querySelectorAll(\x27.tree .tree-inner\x27);
                treeItems.forEach((treeItem) => {
                    const targetId = treeItem.getAttribute(\x27data-tab-target-id\x27);

                    if (!document.getElementById(targetId)) {
                        throw `Tab target \${targetId} does not exist`;
                    }

                    treeItem.addEventListener(\x27click\x27, (e) => {
                        this.#selectTreeItem(treeItem);
                        this.#setRovingTabindex(treeItem);
                        treeItem.focus();

                        e.stopPropagation();
                        return false;
                    });

                    /* left/right/up/down/home/end move focus and selection through the tree */
                    /* (www.w3.org/WAI/ARIA/apg/patterns/treeview/#keyboardinteraction) */
                    treeItem.addEventListener(\x27keydown\x27, (e) => {
                        this.#handleTreeKeydown(e, treeItem);
                    });
                });

                if (treeItems.length > 0) {
                    this.#selectTreeItem(treeItems[0]);
                }
            };

            #selectTreeItem(treeItem) {
                const treePanelId = treeItem.getAttribute(\x27data-tab-target-id\x27);
                const treePanel = document.getElementById(treePanelId);

                if (!treePanel) {
                    throw `The tree panel \${treePanelId} does not exist`;
                }

                if (this.#activeTreeItem) {
                    this.#activeTreeItem.classList.remove(\x27active\x27);
                    this.#activeTreeItem.setAttribute(\x27aria-selected\x27, \x27false\x27);
                }

                if (this.#activeTreePanel) {
                    this.#activeTreePanel.classList.add(\x27hidden\x27);
                }

                treeItem.classList.add(\x27active\x27);
                treeItem.setAttribute(\x27aria-selected\x27, \x27true\x27);
                treePanel.classList.remove(\x27hidden\x27);

                this.#activeTreeItem = treeItem;
                this.#activeTreePanel = treePanel;
            }

            #hasChildren(treeItem) {
                return null !== this.#getChildrenGroup(treeItem);
            }

            #getChildrenGroup(treeItem) {
                return treeItem.parentElement.querySelector(\x27:scope > ul[role=group]\x27);
            }

            #isExpanded(treeItem) {
                const group = this.#getChildrenGroup(treeItem);

                return null !== group && !group.classList.contains(\x27hidden\x27);
            }

            #getParentTreeItem(treeItem) {
                const group = treeItem.closest(\x27ul[role=group]\x27);
                const parentLi = group ? group.closest(\x27li\x27) : null;

                return parentLi ? parentLi.querySelector(\x27:scope > .tree-inner\x27) : null;
            }

            #getVisibleTreeItems() {
                return Array.from(document.querySelectorAll(\x27.tree .tree-inner\x27)).filter((treeItem) => {
                    const group = treeItem.closest(\x27ul[role=group]\x27);

                    return !group || !group.classList.contains(\x27hidden\x27);
                });
            }

            #setRovingTabindex(treeItem) {
                document.querySelectorAll(\x27.tree .tree-inner\x27).forEach((item) => {
                    item.setAttribute(\x27tabindex\x27, item === treeItem ? \x270\x27 : \x27-1\x27);
                });
            }

            #handleTreeKeydown(e, treeItem) {
                const key = e.key;
                const visibleItems = this.#getVisibleTreeItems();
                const currentIndex = visibleItems.indexOf(treeItem);
                let newItem = null;

                if (\x27ArrowDown\x27 === key || \x27ArrowUp\x27 === key) {
                    e.preventDefault();
                    const newIndex = (currentIndex + (\x27ArrowDown\x27 === key ? 1 : -1) + visibleItems.length) % visibleItems.length;
                    newItem = visibleItems[newIndex];
                } else if (\x27ArrowRight\x27 === key) {
                    e.preventDefault();
                    if (this.#hasChildren(treeItem) && !this.#isExpanded(treeItem)) {
                        this.#expandToggler(treeItem.querySelector(\x27.toggle-button\x27));
                        newItem = treeItem;
                    } else if (this.#hasChildren(treeItem)) {
                        newItem = visibleItems[currentIndex + 1] || treeItem;
                    }
                } else if (\x27ArrowLeft\x27 === key) {
                    e.preventDefault();
                    if (this.#hasChildren(treeItem) && this.#isExpanded(treeItem)) {
                        this.#collapseToggler(treeItem.querySelector(\x27.toggle-button\x27));
                        newItem = treeItem;
                    } else {
                        newItem = this.#getParentTreeItem(treeItem) || treeItem;
                    }
                } else if (\x27Home\x27 === key) {
                    e.preventDefault();
                    newItem = visibleItems[0];
                } else if (\x27End\x27 === key) {
                    e.preventDefault();
                    newItem = visibleItems[visibleItems.length - 1];
                } else if (\x27 \x27 === key || \x27Enter\x27 === key) {
                    e.preventDefault();
                    this.#selectTreeItem(treeItem);

                    return;
                } else {
                    return;
                }

                if (newItem) {
                    this.#selectTreeItem(newItem);
                    this.#setRovingTabindex(newItem);
                    newItem.focus();
                }
            }

            #initTogglerButtons() {
                this.#togglerStates = this.#getTogglerStates();
                if (!this.#isObject(this.#togglerStates)) {
                    this.#togglerStates = {};
                }

                const buttons = document.querySelectorAll(\x27.toggle-button\x27);
                buttons.forEach((button) => {
                    const targetId = button.getAttribute(\x27data-toggle-target-id\x27);
                    const target = document.getElementById(targetId);

                    if (!target) {
                        throw `Toggle target \${targetId} does not exist`;
                    }

                    // correct the initial state of the button
                    if (target.classList.contains(\x27hidden\x27)) {
                        button.classList.add(\x27closed\x27);
                    }

                    button.addEventListener(\x27click\x27, (e) => {
                        this.#toggleToggler(button);

                        e.stopPropagation();
                        return false;
                    });

                    if (this.#togglerStates.hasOwnProperty(targetId)) {
                        // open or collapse based on stored data
                        if (0 === this.#togglerStates[targetId]) {
                            this.#collapseToggler(button);
                        } else {
                            this.#expandToggler(button);
                        }
                    }
                });
            };

            #isTogglerCollapsed(button) {
                return button.classList.contains(\x27closed\x27);
            }

            #isTogglerExpanded(button) {
                return !this.#isTogglerCollapsed(button);
            }

            #expandToggler(button) {
                const targetId = button.getAttribute(\x27data-toggle-target-id\x27);
                const target = document.getElementById(targetId);

                if (!target) {
                    throw \"Toggle target \" + targetId + \" does not exist\";
                }

                if (this.#isTogglerCollapsed(button)) {
                    button.classList.remove(\x27closed\x27);
                    target.classList.remove(\x27hidden\x27);
                    button.closest(\x27.tree-inner\x27)?.setAttribute(\x27aria-expanded\x27, \x27true\x27);

                    this.#togglerStates[targetId] = 1;
                    this.#saveTogglerStates();
                }
            }

            #collapseToggler(button) {
                const targetId = button.getAttribute(\x27data-toggle-target-id\x27);
                const target = document.getElementById(targetId);

                if (!target) {
                    throw `Toggle target \${targetId} does not exist`;
                }

                if (this.#isTogglerExpanded(button)) {
                    button.classList.add(\x27closed\x27);
                    target.classList.add(\x27hidden\x27);
                    button.closest(\x27.tree-inner\x27)?.setAttribute(\x27aria-expanded\x27, \x27false\x27);

                    this.#togglerStates[targetId] = 0;
                    this.#saveTogglerStates();
                }
            }

            #toggleToggler(button) {
                if (button.classList.contains(\x27closed\x27)) {
                    this.#expandToggler(button);
                } else {
                    this.#collapseToggler(button);
                }
            }

            #saveTogglerStates() {
                this.#storage.setItem(this.#storageKey, JSON.stringify(this.#togglerStates));
            }

            #getTogglerStates() {
                const data = this.#storage.getItem(this.#storageKey);

                if (null !== data) {
                    try {
                        return JSON.parse(data);
                    } catch(e) {
                    }
                }

                return {};
            }

            #isObject(variable) {
                return null !== variable && \x27object\x27 === typeof variable && !Array.isArray(variable);
            }
        }
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 479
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

        // line 480
        yield "    <h2>Forms</h2>

    ";
        // line 482
        if ((($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 482, $this->source); })()), "data", [], "any", false, false, false, 482), "forms", [], "any", false, false, false, 482))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 483
            yield "        <div class=\"tree-wrapper\">
            <div id=\"tree-menu\" class=\"tree\">
                <ul role=\"tree\" aria-label=\"Forms\">
                ";
            // line 486
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 486, $this->source); })()), "data", [], "any", false, false, false, 486), "forms", [], "any", false, false, false, 486));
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
            foreach ($context['_seq'] as $context["formName"] => $context["formData"]) {
                // line 487
                yield "                    ";
                yield (string) $this->getMacroNamespace()->call("form_tree_entry", [$context["formName"], $context["formData"], true, 1, Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 487, $this->source); })()), "data", [], "any", false, false, false, 487), "forms", [], "any", false, false, false, 487)), CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 487), CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 487)], $context, 487, $this->source);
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
            unset($context['_seq'], $context['formName'], $context['formData'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 489
            yield "                </ul>
            </div>

            <div id=\"tree-details-container\">
                ";
            // line 493
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 493, $this->source); })()), "data", [], "any", false, false, false, 493), "forms", [], "any", false, false, false, 493));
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
            foreach ($context['_seq'] as $context["formName"] => $context["formData"]) {
                // line 494
                yield "                    ";
                yield (string) $this->getMacroNamespace()->call("form_tree_details", [$context["formName"], $context["formData"], CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 494, $this->source); })()), "data", [], "any", false, false, false, 494), "forms_by_hash", [], "any", false, false, false, 494), CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 494)], $context, 494, $this->source);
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
            unset($context['_seq'], $context['formName'], $context['formData'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 496
            yield "            </div>
        </div>
    ";
        } else {
            // line 499
            yield "        <div class=\"empty empty-panel\">
            <p>No forms were submitted.</p>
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
            "form_tree_entry" => new \Twig\TwigMacro("form_tree_entry", function ($name = null, $data = null, $is_root = null, $level = null, $setsize = null, $posinset = null, $is_first = null, ...$varargs): string|Markup {
                // line 505
                $macros = $this->macros;
                $context = [
                    "name" => $name,
                    "data" => $data,
                    "is_root" => $is_root,
                    "level" => $level,
                    "setsize" => $setsize,
                    "posinset" => $posinset,
                    "is_first" => $is_first,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "form_tree_entry"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "form_tree_entry"));

                    // line 506
                    yield "    ";
                    $context["has_error"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "errors", [], "any", true, true, false, 506) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 506, $this->source); })()), "errors", [], "any", false, false, false, 506)) > 0));
                    // line 507
                    yield "    ";
                    $context["has_descendant_error"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "has_children_error", [], "any", true, true, false, 507)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 507, $this->source); })()), "has_children_error", [], "any", false, false, false, 507), false)) : (false));
                    // line 508
                    yield "    ";
                    $context["is_expanded_initially"] = ((($tmp = (isset($context["is_root"]) || array_key_exists("is_root", $context) ? $context["is_root"] : (function () { throw new RuntimeError('Variable "is_root" does not exist.', 508, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) || (($tmp = (isset($context["has_descendant_error"]) || array_key_exists("has_descendant_error", $context) ? $context["has_descendant_error"] : (function () { throw new RuntimeError('Variable "has_descendant_error" does not exist.', 508, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp));
                    // line 509
                    yield "    <li role=\"none\">
        <div class=\"tree-inner\"
            role=\"treeitem\"
            tabindex=\"";
                    // line 512
                    yield (string) (((($tmp = (isset($context["is_first"]) || array_key_exists("is_first", $context) ? $context["is_first"] : (function () { throw new RuntimeError('Variable "is_first" does not exist.', 512, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("0") : ("-1"));
                    yield "\"
            aria-selected=\"";
                    // line 513
                    yield (string) (((($tmp = (isset($context["is_first"]) || array_key_exists("is_first", $context) ? $context["is_first"] : (function () { throw new RuntimeError('Variable "is_first" does not exist.', 513, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                    yield "\"
            ";
                    // line 514
                    if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 514, $this->source); })()), "children", [], "any", false, false, false, 514))) {
                        yield "aria-expanded=\"";
                        yield (string) (((($tmp = (isset($context["is_expanded_initially"]) || array_key_exists("is_expanded_initially", $context) ? $context["is_expanded_initially"] : (function () { throw new RuntimeError('Variable "is_expanded_initially" does not exist.', 514, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                        yield "\"";
                    }
                    // line 515
                    yield "            data-tab-target-id=\"";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 515, $this->source); })()), "id", [], "any", false, false, false, 515), "html", null, true);
                    yield "-details\"
            title=\"";
                    // line 516
                    yield (string) $this->escaper->escape(((array_key_exists("name", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 516, $this->source); })()), "(no name)")) : ("(no name)")), "html", null, true);
                    yield "\"
            aria-level=\"";
                    // line 517
                    yield (string) $this->escaper->escape((isset($context["level"]) || array_key_exists("level", $context) ? $context["level"] : (function () { throw new RuntimeError('Variable "level" does not exist.', 517, $this->source); })()), "html", null, true);
                    yield "\"
            aria-setsize=\"";
                    // line 518
                    yield (string) $this->escaper->escape((isset($context["setsize"]) || array_key_exists("setsize", $context) ? $context["setsize"] : (function () { throw new RuntimeError('Variable "setsize" does not exist.', 518, $this->source); })()), "html", null, true);
                    yield "\"
            aria-posinset=\"";
                    // line 519
                    yield (string) $this->escaper->escape((isset($context["posinset"]) || array_key_exists("posinset", $context) ? $context["posinset"] : (function () { throw new RuntimeError('Variable "posinset" does not exist.', 519, $this->source); })()), "html", null, true);
                    yield "\"
            aria-label=\"";
                    // line 520
                    yield (string) $this->escaper->escape(((array_key_exists("name", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 520, $this->source); })()), "(no name)")) : ("(no name)")), "html", null, true);
                    if ((($tmp = (isset($context["has_error"]) || array_key_exists("has_error", $context) ? $context["has_error"] : (function () { throw new RuntimeError('Variable "has_error" does not exist.', 520, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield ", ";
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 520, $this->source); })()), "errors", [], "any", false, false, false, 520)), "html", null, true);
                        yield " error";
                        yield (string) (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 520, $this->source); })()), "errors", [], "any", false, false, false, 520)) > 1)) ? ("s") : (""));
                    } elseif ((($tmp = (isset($context["has_descendant_error"]) || array_key_exists("has_descendant_error", $context) ? $context["has_descendant_error"] : (function () { throw new RuntimeError('Variable "has_descendant_error" does not exist.', 520, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield ", contains errors";
                    }
                    yield "\">
            ";
                    // line 521
                    if ((($tmp = (isset($context["has_error"]) || array_key_exists("has_error", $context) ? $context["has_error"] : (function () { throw new RuntimeError('Variable "has_error" does not exist.', 521, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 522
                        yield "                <div class=\"badge-error\">";
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 522, $this->source); })()), "errors", [], "any", false, false, false, 522)), "html", null, true);
                        yield "</div>
            ";
                    }
                    // line 524
                    yield "
            ";
                    // line 525
                    if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 525, $this->source); })()), "children", [], "any", false, false, false, 525))) {
                        // line 526
                        yield "                <button class=\"toggle-button\" data-toggle-target-id=\"";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 526, $this->source); })()), "id", [], "any", false, false, false, 526), "html", null, true);
                        yield "-children\" tabindex=\"-1\" aria-hidden=\"true\">
                    ";
                        // line 527
                        yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/chevron-down.svg");
                        yield "
                </button>
            ";
                    } else {
                        // line 530
                        yield "                <div class=\"toggle-icon empty\"></div>
            ";
                    }
                    // line 532
                    yield "
            <span ";
                    // line 533
                    if (((($tmp = (isset($context["has_error"]) || array_key_exists("has_error", $context) ? $context["has_error"] : (function () { throw new RuntimeError('Variable "has_error" does not exist.', 533, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) || (($tmp = (isset($context["has_descendant_error"]) || array_key_exists("has_descendant_error", $context) ? $context["has_descendant_error"] : (function () { throw new RuntimeError('Variable "has_descendant_error" does not exist.', 533, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                        yield "class=\"has-error\"";
                    }
                    yield ">
                ";
                    // line 534
                    yield (string) $this->escaper->escape(((array_key_exists("name", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 534, $this->source); })()), "(no name)")) : ("(no name)")), "html", null, true);
                    yield "
            </span>
        </div>

        ";
                    // line 538
                    if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 538, $this->source); })()), "children", [], "any", false, false, false, 538))) {
                        // line 539
                        yield "            <ul role=\"group\" id=\"";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 539, $this->source); })()), "id", [], "any", false, false, false, 539), "html", null, true);
                        yield "-children\" ";
                        if ( !(($tmp = (isset($context["is_expanded_initially"]) || array_key_exists("is_expanded_initially", $context) ? $context["is_expanded_initially"] : (function () { throw new RuntimeError('Variable "is_expanded_initially" does not exist.', 539, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "class=\"hidden\"";
                        }
                        yield ">
                ";
                        // line 540
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 540, $this->source); })()), "children", [], "any", false, false, false, 540));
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
                        foreach ($context['_seq'] as $context["childName"] => $context["childData"]) {
                            // line 541
                            yield "                    ";
                            yield (string) $this->getMacroNamespace()->call("form_tree_entry", [$context["childName"], $context["childData"], false, ((isset($context["level"]) || array_key_exists("level", $context) ? $context["level"] : (function () { throw new RuntimeError('Variable "level" does not exist.', 541, $this->source); })()) + 1), Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 541, $this->source); })()), "children", [], "any", false, false, false, 541)), CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 541), false], $context, 541, $this->source);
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
                        unset($context['_seq'], $context['childName'], $context['childData'], $context['_parent'], $context['loop']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                        // line 543
                        yield "            </ul>
        ";
                    }
                    // line 545
                    yield "    </li>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["name" => false, "data" => false, "is_root" => false, "level" => false, "setsize" => false, "posinset" => false, "is_first" => false], false),
            "form_tree_details" => new \Twig\TwigMacro("form_tree_details", function ($name = null, $data = null, $forms_by_hash = null, $show = false, ...$varargs): string|Markup {
                // line 548
                $macros = $this->macros;
                $context = [
                    "name" => $name,
                    "data" => $data,
                    "forms_by_hash" => $forms_by_hash,
                    "show" => $show,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "form_tree_details"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "form_tree_details"));

                    // line 549
                    yield "    <div class=\"tree-details";
                    if ( !(($tmp = ((array_key_exists("show", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["show"]) || array_key_exists("show", $context) ? $context["show"] : (function () { throw new RuntimeError('Variable "show" does not exist.', 549, $this->source); })()), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " hidden";
                    }
                    yield "\" ";
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "id", [], "any", true, true, false, 549)) {
                        yield "id=\"";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 549, $this->source); })()), "id", [], "any", false, false, false, 549), "html", null, true);
                        yield "-details\"";
                    }
                    yield ">
        <h2>";
                    // line 550
                    yield (string) $this->escaper->escape(((array_key_exists("name", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 550, $this->source); })()), "(no name)")) : ("(no name)")), "html", null, true);
                    yield "</h2>
        ";
                    // line 551
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "type_class", [], "any", true, true, false, 551)) {
                        // line 552
                        yield "            <div class=\"form-type-class\">
                <span class=\"form-type-class-label\">Form type:</span>
                ";
                        // line 554
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 554, $this->source); })()), "type_class", [], "any", false, false, false, 554));
                        yield "
            </div>
        ";
                    }
                    // line 557
                    yield "
        ";
                    // line 558
                    $context["form_has_errors"] =  !Twig\Extension\CoreExtension::testEmpty((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "errors", [], "any", true, true, false, 558) &&  !(null === ($_v0 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 558, $this->source); })()), "errors", [], "any", false, false, false, 558))))) ? ([$_v0, $_v0 = null][0]) : ([])));
                    // line 559
                    yield "        <div class=\"sf-tabs\">
            <div class=\"tab ";
                    // line 560
                    yield (string) (((($tmp = (isset($context["form_has_errors"]) || array_key_exists("form_has_errors", $context) ? $context["form_has_errors"] : (function () { throw new RuntimeError('Variable "form_has_errors" does not exist.', 560, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("active") : ("disabled"));
                    yield "\">
                <h3 class=\"tab-title\">Errors</h3>

                <div class=\"tab-content\">
                    ";
                    // line 564
                    yield (string) $this->getMacroNamespace()->call("render_form_errors", [(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 564, $this->source); })())], $context, 564, $this->source);
                    yield "
                </div>
            </div>

            <div class=\"tab ";
                    // line 568
                    yield (string) (( !(($tmp = (isset($context["form_has_errors"]) || array_key_exists("form_has_errors", $context) ? $context["form_has_errors"] : (function () { throw new RuntimeError('Variable "form_has_errors" does not exist.', 568, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("active") : (""));
                    yield "\">
                <h3 class=\"tab-title\">Default Data</h3>

                <div class=\"tab-content\">
                    ";
                    // line 572
                    yield (string) $this->getMacroNamespace()->call("render_form_default_data", [(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 572, $this->source); })())], $context, 572, $this->source);
                    yield "
                </div>
            </div>

            <div class=\"tab ";
                    // line 576
                    yield (string) ((Twig\Extension\CoreExtension::testEmpty((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "submitted_data", [], "any", true, true, false, 576) &&  !(null === ($_v1 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 576, $this->source); })()), "submitted_data", [], "any", false, false, false, 576))))) ? ([$_v1, $_v1 = null][0]) : ([])))) ? ("disabled") : (""));
                    yield "\">
                <h3 class=\"tab-title\">Submitted Data</h3>

                <div class=\"tab-content\">
                    ";
                    // line 580
                    yield (string) $this->getMacroNamespace()->call("render_form_submitted_data", [(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 580, $this->source); })())], $context, 580, $this->source);
                    yield "
                </div>
            </div>

            <div class=\"tab ";
                    // line 584
                    yield (string) ((Twig\Extension\CoreExtension::testEmpty((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "passed_options", [], "any", true, true, false, 584) &&  !(null === ($_v2 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 584, $this->source); })()), "passed_options", [], "any", false, false, false, 584))))) ? ([$_v2, $_v2 = null][0]) : ([])))) ? ("disabled") : (""));
                    yield "\">
                <h3 class=\"tab-title\">Passed Options</h3>

                <div class=\"tab-content\">
                    ";
                    // line 588
                    yield (string) $this->getMacroNamespace()->call("render_form_passed_options", [(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 588, $this->source); })())], $context, 588, $this->source);
                    yield "
                </div>
            </div>

            <div class=\"tab ";
                    // line 592
                    yield (string) ((Twig\Extension\CoreExtension::testEmpty((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "resolved_options", [], "any", true, true, false, 592) &&  !(null === ($_v3 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 592, $this->source); })()), "resolved_options", [], "any", false, false, false, 592))))) ? ([$_v3, $_v3 = null][0]) : ([])))) ? ("disabled") : (""));
                    yield "\">
                <h3 class=\"tab-title\">Resolved Options</h3>

                <div class=\"tab-content\">
                    ";
                    // line 596
                    yield (string) $this->getMacroNamespace()->call("render_form_resolved_options", [(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 596, $this->source); })())], $context, 596, $this->source);
                    yield "
                </div>
            </div>

            <div class=\"tab ";
                    // line 600
                    yield (string) ((Twig\Extension\CoreExtension::testEmpty((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "view_vars", [], "any", true, true, false, 600) &&  !(null === ($_v4 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 600, $this->source); })()), "view_vars", [], "any", false, false, false, 600))))) ? ([$_v4, $_v4 = null][0]) : ([])))) ? ("disabled") : (""));
                    yield "\">
                <h3 class=\"tab-title\">View Vars</h3>

                <div class=\"tab-content\">
                    ";
                    // line 604
                    yield (string) $this->getMacroNamespace()->call("render_form_view_variables", [(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 604, $this->source); })())], $context, 604, $this->source);
                    yield "
                </div>
            </div>
        </div>
    </div>

    ";
                    // line 610
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 610, $this->source); })()), "children", [], "any", false, false, false, 610));
                    foreach ($context['_seq'] as $context["childName"] => $context["childData"]) {
                        // line 611
                        yield "        ";
                        yield (string) $this->getMacroNamespace()->call("form_tree_details", [$context["childName"], $context["childData"], (isset($context["forms_by_hash"]) || array_key_exists("forms_by_hash", $context) ? $context["forms_by_hash"] : (function () { throw new RuntimeError('Variable "forms_by_hash" does not exist.', 611, $this->source); })())], $context, 611, $this->source);
                        yield "
    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['childName'], $context['childData'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["name" => false, "data" => false, "forms_by_hash" => false, "show" => true], false),
            "render_form_errors" => new \Twig\TwigMacro("render_form_errors", function ($data = null, ...$varargs): string|Markup {
                // line 615
                $macros = $this->macros;
                $context = [
                    "data" => $data,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_errors"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_errors"));

                    // line 616
                    yield "    ";
                    if ((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "errors", [], "any", true, true, false, 616) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 616, $this->source); })()), "errors", [], "any", false, false, false, 616)) > 0))) {
                        // line 617
                        yield "        <div class=\"errors\">
            <table id=\"";
                        // line 618
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 618, $this->source); })()), "id", [], "any", false, false, false, 618), "html", null, true);
                        yield "-errors\">
                <thead>
                <tr>
                    <th>Message</th>
                    <th>Origin</th>
                    <th>Cause</th>
                </tr>
                </thead>
                <tbody>
                ";
                        // line 627
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 627, $this->source); })()), "errors", [], "any", false, false, false, 627));
                        foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
                            // line 628
                            yield "                    <tr>
                        <td>";
                            // line 629
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "message", [], "any", false, false, false, 629), "html", null, true);
                            yield "</td>
                        <td>
                            ";
                            // line 631
                            if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "origin", [], "any", false, false, false, 631))) {
                                // line 632
                                yield "                                <em>This form.</em>
                            ";
                            } elseif ( !CoreExtension::getAttribute($this->env, $this->source,                             // line 633
($context["forms_by_hash"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["error"], "origin", [], "any", false, false, false, 633), [], "array", true, true, false, 633)) {
                                // line 634
                                yield "                                <em>Unknown.</em>
                            ";
                            } else {
                                // line 636
                                yield "                                ";
                                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["forms_by_hash"]) || array_key_exists("forms_by_hash", $context) ? $context["forms_by_hash"] : (function () { throw new RuntimeError('Variable "forms_by_hash" does not exist.', 636, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["error"], "origin", [], "any", false, false, false, 636), [], "array", false, false, false, 636), "name", [], "any", false, false, false, 636), "html", null, true);
                                yield "
                            ";
                            }
                            // line 638
                            yield "                        </td>
                        <td>
                            ";
                            // line 640
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["error"], "trace", [], "any", false, false, false, 640)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 641
                                yield "                                <span class=\"newline\">Caused by:</span>
                                ";
                                // line 642
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "trace", [], "any", false, false, false, 642));
                                foreach ($context['_seq'] as $context["_key"] => $context["stacked"]) {
                                    // line 643
                                    yield "                                    ";
                                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, $context["stacked"]);
                                    yield "
                                ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['stacked'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent);
                                $context += $_parent;
                                // line 645
                                yield "                            ";
                            } else {
                                // line 646
                                yield "                                <em>Unknown.</em>
                            ";
                            }
                            // line 648
                            yield "                        </td>
                    </tr>
                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                        // line 651
                        yield "                </tbody>
            </table>
        </div>
    ";
                    } else {
                        // line 655
                        yield "        <div class=\"empty\">
            <p>This form has no errors.</p>
        </div>
    ";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["data" => false], false),
            "render_form_default_data" => new \Twig\TwigMacro("render_form_default_data", function ($data = null, ...$varargs): string|Markup {
                // line 661
                $macros = $this->macros;
                $context = [
                    "data" => $data,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_default_data"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_default_data"));

                    // line 662
                    yield "    ";
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "default_data", [], "any", true, true, false, 662)) {
                        // line 663
                        yield "        <table>
            <thead>
            <tr>
                <th class=\"sf-profiler-form-col-property\">Property</th>
                <th>Value</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Model Format</th>
                <td>
                    ";
                        // line 674
                        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "default_data", [], "any", false, true, false, 674), "model", [], "any", true, true, false, 674)) {
                            // line 675
                            yield "                        ";
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 675, $this->source); })()), "default_data", [], "any", false, false, false, 675), "seek", ["model"], "method", false, false, false, 675));
                            yield "
                    ";
                        } else {
                            // line 677
                            yield "                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    ";
                        }
                        // line 679
                        yield "                </td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Normalized Format</th>
                <td>";
                        // line 683
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 683, $this->source); })()), "default_data", [], "any", false, false, false, 683), "seek", ["norm"], "method", false, false, false, 683));
                        yield "</td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">View Format</th>
                <td>
                    ";
                        // line 688
                        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "default_data", [], "any", false, true, false, 688), "view", [], "any", true, true, false, 688)) {
                            // line 689
                            yield "                        ";
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 689, $this->source); })()), "default_data", [], "any", false, false, false, 689), "seek", ["view"], "method", false, false, false, 689));
                            yield "
                    ";
                        } else {
                            // line 691
                            yield "                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    ";
                        }
                        // line 693
                        yield "                </td>
            </tr>
            </tbody>
        </table>
    ";
                    } else {
                        // line 698
                        yield "        <div class=\"empty\">
            <p>No default data defined.</p>
        </div>
    ";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["data" => false], false),
            "render_form_submitted_data" => new \Twig\TwigMacro("render_form_submitted_data", function ($data = null, ...$varargs): string|Markup {
                // line 704
                $macros = $this->macros;
                $context = [
                    "data" => $data,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_submitted_data"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_submitted_data"));

                    // line 705
                    yield "    ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "submitted_data", [], "any", false, true, false, 705), "norm", [], "any", true, true, false, 705)) {
                        // line 706
                        yield "        <table>
            <thead>
            <tr>
                <th class=\"sf-profiler-form-col-property\">Property</th>
                <th>Value</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th class=\"font-normal\" scope=\"row\">View Format</th>
                <td>
                    ";
                        // line 717
                        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "submitted_data", [], "any", false, true, false, 717), "view", [], "any", true, true, false, 717)) {
                            // line 718
                            yield "                        ";
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 718, $this->source); })()), "submitted_data", [], "any", false, false, false, 718), "seek", ["view"], "method", false, false, false, 718));
                            yield "
                    ";
                        } else {
                            // line 720
                            yield "                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    ";
                        }
                        // line 722
                        yield "                </td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Normalized Format</th>
                <td>";
                        // line 726
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 726, $this->source); })()), "submitted_data", [], "any", false, false, false, 726), "seek", ["norm"], "method", false, false, false, 726));
                        yield "</td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Model Format</th>
                <td>
                    ";
                        // line 731
                        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "submitted_data", [], "any", false, true, false, 731), "model", [], "any", true, true, false, 731)) {
                            // line 732
                            yield "                        ";
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 732, $this->source); })()), "submitted_data", [], "any", false, false, false, 732), "seek", ["model"], "method", false, false, false, 732));
                            yield "
                    ";
                        } else {
                            // line 734
                            yield "                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    ";
                        }
                        // line 736
                        yield "                </td>
            </tr>
            </tbody>
        </table>
    ";
                    } else {
                        // line 741
                        yield "        <div class=\"empty\">
            <p>This form was not submitted.</p>
        </div>
    ";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["data" => false], false),
            "render_form_passed_options" => new \Twig\TwigMacro("render_form_passed_options", function ($data = null, ...$varargs): string|Markup {
                // line 747
                $macros = $this->macros;
                $context = [
                    "data" => $data,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_passed_options"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_passed_options"));

                    // line 748
                    yield "    ";
                    if ( !Twig\Extension\CoreExtension::testEmpty((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "passed_options", [], "any", true, true, false, 748) &&  !(null === ($_v5 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 748, $this->source); })()), "passed_options", [], "any", false, false, false, 748))))) ? ([$_v5, $_v5 = null][0]) : ([])))) {
                        // line 749
                        yield "        <table>
            <thead>
            <tr>
                <th class=\"sf-profiler-form-col-property\">Option</th>
                <th>Passed Value</th>
                <th>Resolved Value</th>
            </tr>
            </thead>
            <tbody>
            ";
                        // line 758
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 758, $this->source); })()), "passed_options", [], "any", false, false, false, 758));
                        foreach ($context['_seq'] as $context["option"] => $context["value"]) {
                            // line 759
                            yield "                <tr>
                    <th>";
                            // line 760
                            yield (string) $this->escaper->escape($context["option"], "html", null, true);
                            yield "</th>
                    <td>";
                            // line 761
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, $context["value"]);
                            yield "</td>
                    <td>
                        ";
                            // line 764
                            yield "                        ";
                            $context["option_value"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["value"], "value", [], "any", true, true, false, 764)) ? (CoreExtension::getAttribute($this->env, $this->source, $context["value"], "value", [], "any", false, false, false, 764)) : ($context["value"]));
                            // line 765
                            yield "                        ";
                            $context["resolved_option_value"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "resolved_options", [], "any", false, true, false, 765), $context["option"], [], "array", false, true, false, 765), "value", [], "any", true, true, false, 765)) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                             // line 766
(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 766, $this->source); })()), "resolved_options", [], "any", false, false, false, 766), $context["option"], [], "array", false, false, false, 766), "value", [], "any", false, false, false, 766)) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                             // line 767
(isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 767, $this->source); })()), "resolved_options", [], "any", false, false, false, 767), $context["option"], [], "array", false, false, false, 767)));
                            // line 768
                            yield "                        ";
                            if (((isset($context["resolved_option_value"]) || array_key_exists("resolved_option_value", $context) ? $context["resolved_option_value"] : (function () { throw new RuntimeError('Variable "resolved_option_value" does not exist.', 768, $this->source); })()) == (isset($context["option_value"]) || array_key_exists("option_value", $context) ? $context["option_value"] : (function () { throw new RuntimeError('Variable "option_value" does not exist.', 768, $this->source); })()))) {
                                // line 769
                                yield "                            <em class=\"font-normal text-muted\">same as passed value</em>
                        ";
                            } else {
                                // line 771
                                yield "                            ";
                                yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 771, $this->source); })()), "resolved_options", [], "any", false, false, false, 771), "seek", [$context["option"]], "method", false, false, false, 771));
                                yield "
                        ";
                            }
                            // line 773
                            yield "                    </td>
                </tr>
            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['option'], $context['value'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                        // line 776
                        yield "            </tbody>
        </table>
    ";
                    } else {
                        // line 779
                        yield "        <div class=\"empty\">
            <p>No options were passed when constructing this form.</p>
        </div>
    ";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["data" => false], false),
            "render_form_resolved_options" => new \Twig\TwigMacro("render_form_resolved_options", function ($data = null, ...$varargs): string|Markup {
                // line 785
                $macros = $this->macros;
                $context = [
                    "data" => $data,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_resolved_options"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_resolved_options"));

                    // line 786
                    yield "    <table>
        <thead>
        <tr>
            <th class=\"sf-profiler-form-col-property\">Option</th>
            <th>Value</th>
        </tr>
        </thead>
        <tbody>
        ";
                    // line 794
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "resolved_options", [], "any", true, true, false, 794) &&  !(null === ($_v6 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 794, $this->source); })()), "resolved_options", [], "any", false, false, false, 794))))) ? ([$_v6, $_v6 = null][0]) : ([])));
                    foreach ($context['_seq'] as $context["option"] => $context["value"]) {
                        // line 795
                        yield "            <tr>
                <th scope=\"row\">";
                        // line 796
                        yield (string) $this->escaper->escape($context["option"], "html", null, true);
                        yield "</th>
                <td>";
                        // line 797
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, $context["value"]);
                        yield "</td>
            </tr>
        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['option'], $context['value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 800
                    yield "        </tbody>
    </table>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["data" => false], false),
            "render_form_view_variables" => new \Twig\TwigMacro("render_form_view_variables", function ($data = null, ...$varargs): string|Markup {
                // line 804
                $macros = $this->macros;
                $context = [
                    "data" => $data,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_view_variables"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_form_view_variables"));

                    // line 805
                    yield "    <table>
        <thead>
        <tr>
            <th class=\"sf-profiler-form-col-property\">Variable</th>
            <th>Value</th>
        </tr>
        </thead>
        <tbody>
        ";
                    // line 813
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "view_vars", [], "any", true, true, false, 813) &&  !(null === ($_v7 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 813, $this->source); })()), "view_vars", [], "any", false, false, false, 813))))) ? ([$_v7, $_v7 = null][0]) : ([])));
                    foreach ($context['_seq'] as $context["variable"] => $context["value"]) {
                        // line 814
                        yield "            <tr>
                <th scope=\"row\">";
                        // line 815
                        yield (string) $this->escaper->escape($context["variable"], "html", null, true);
                        yield "</th>
                <td>";
                        // line 816
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, $context["value"]);
                        yield "</td>
            </tr>
        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['variable'], $context['value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 819
                    yield "        </tbody>
    </table>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["data" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@WebProfiler/Collector/form.html.twig";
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
        return array (  1677 => 819,  1667 => 816,  1663 => 815,  1660 => 814,  1656 => 813,  1646 => 805,  1630 => 804,  1616 => 800,  1606 => 797,  1602 => 796,  1599 => 795,  1595 => 794,  1585 => 786,  1569 => 785,  1553 => 779,  1548 => 776,  1539 => 773,  1533 => 771,  1529 => 769,  1526 => 768,  1524 => 767,  1523 => 766,  1521 => 765,  1518 => 764,  1513 => 761,  1509 => 760,  1506 => 759,  1502 => 758,  1491 => 749,  1488 => 748,  1472 => 747,  1456 => 741,  1449 => 736,  1445 => 734,  1439 => 732,  1437 => 731,  1429 => 726,  1423 => 722,  1419 => 720,  1413 => 718,  1411 => 717,  1398 => 706,  1395 => 705,  1379 => 704,  1363 => 698,  1356 => 693,  1352 => 691,  1346 => 689,  1344 => 688,  1336 => 683,  1330 => 679,  1326 => 677,  1320 => 675,  1318 => 674,  1305 => 663,  1302 => 662,  1286 => 661,  1270 => 655,  1264 => 651,  1255 => 648,  1251 => 646,  1248 => 645,  1238 => 643,  1234 => 642,  1231 => 641,  1229 => 640,  1225 => 638,  1219 => 636,  1215 => 634,  1213 => 633,  1210 => 632,  1208 => 631,  1203 => 629,  1200 => 628,  1196 => 627,  1184 => 618,  1181 => 617,  1178 => 616,  1162 => 615,  1142 => 611,  1138 => 610,  1129 => 604,  1122 => 600,  1115 => 596,  1108 => 592,  1101 => 588,  1094 => 584,  1087 => 580,  1080 => 576,  1073 => 572,  1066 => 568,  1059 => 564,  1052 => 560,  1049 => 559,  1047 => 558,  1044 => 557,  1038 => 554,  1034 => 552,  1032 => 551,  1028 => 550,  1015 => 549,  996 => 548,  983 => 545,  979 => 543,  961 => 541,  944 => 540,  935 => 539,  933 => 538,  926 => 534,  920 => 533,  917 => 532,  913 => 530,  907 => 527,  902 => 526,  900 => 525,  897 => 524,  891 => 522,  889 => 521,  877 => 520,  873 => 519,  869 => 518,  865 => 517,  861 => 516,  856 => 515,  850 => 514,  846 => 513,  842 => 512,  837 => 509,  834 => 508,  831 => 507,  828 => 506,  806 => 505,  787 => 499,  782 => 496,  764 => 494,  747 => 493,  741 => 489,  723 => 487,  706 => 486,  701 => 483,  699 => 482,  695 => 480,  682 => 479,  399 => 207,  386 => 206,  210 => 41,  197 => 40,  185 => 37,  179 => 34,  176 => 33,  174 => 32,  169 => 30,  162 => 29,  149 => 28,  135 => 24,  132 => 23,  123 => 20,  116 => 16,  112 => 14,  110 => 13,  107 => 12,  100 => 9,  94 => 7,  91 => 6,  88 => 5,  85 => 4,  72 => 3,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@WebProfiler/Profiler/layout.html.twig\x27 %}

{% block toolbar %}
    {% if collector.data.nb_errors > 0 or collector.data.forms|length %}
        {% set status_color = collector.data.nb_errors ? \x27red\x27 %}
        {% set icon %}
            {{ source(\x27@WebProfiler/Icon/form.svg\x27) }}
            <span class=\"sf-toolbar-value\">
                {{ collector.data.nb_errors ?: collector.data.forms|length }}
            </span>
        {% endset %}

        {% set text %}
            <div class=\"sf-toolbar-info-piece\">
                <b>Number of forms</b>
                <span class=\"sf-toolbar-status\">{{ collector.data.forms|length }}</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Number of errors</b>
                <span class=\"sf-toolbar-status sf-toolbar-status-{{ collector.data.nb_errors > 0 ? \x27red\x27 }}\">{{ collector.data.nb_errors }}</span>
            </div>
        {% endset %}

        {{ include(\x27@WebProfiler/Profiler/toolbar_item.html.twig\x27, {link: profiler_url, status: status_color}) }}
    {% endif %}
{% endblock %}

{% block menu %}
    <span class=\"label label-status-{{ collector.data.nb_errors ? \x27error\x27 }} {{ collector.data.forms is empty ? \x27disabled\x27 }}\">
        <span class=\"icon\" aria-hidden=\"true\">{{ source(\x27@WebProfiler/Icon/form.svg\x27) }}</span>
        <strong>Forms</strong>
        {% if collector.data.nb_errors > 0 %}
            <span class=\"count\">
                <span>{{ collector.data.nb_errors }}</span>
            </span>
        {% endif %}
    </span>
{% endblock %}

{% block stylesheets %}
    {{ parent() }}

    <style>
        .form-type-class {
            font-size: var(--font-size-body);
            display: flex;
            margin: 0 0 15px;
        }
        .form-type-class-label {
            margin-right: 4px;
        }
        .form-type-class pre.sf-dump {
            font-family: var(--font-family-system) !important;
            font-size: var(--font-size-body) !important;
            margin-left: 5px;
        }
        .form-type-class .sf-dump .sf-dump-str {
            color: var(--color-link) !important;
            text-decoration: underline;
        }
        .form-type-class .sf-dump .sf-dump-str:hover {
            text-decoration: none;
        }

        .sf-profiler-form-col-property { width: 180px; }

        .tree-wrapper { display: flex; gap: 0; }

        #tree-menu {
            padding-right: 10px;
            width: 220px;
        }
        #tree-menu ul {
            list-style: none;
            margin: 0;
            padding-left: 0;
        }
        #tree-menu li {
            margin: 0;
            padding: 0;
            width: 100%;
        }
        #tree-menu .empty {
            border: 0;
            box-shadow: none !important;
            padding: 0;
        }
        #tree-details-container {
            border-left: 1px solid var(--table-border-color);
            padding-left: 20px;
            flex: 1;
            min-width: 0;
        }
        .tree-details {
            padding-bottom: 40px;
        }
        .tree-details h3 {
            font-size: 18px;
            position: relative;
        }

        .toggle-icon {
            display: inline-block;
        }
        .closed .toggle-icon, .closed.toggle-icon {
        }

        .tree .tree-inner {
            cursor: pointer;
            padding: 5px 7px 5px 22px;
            position: relative;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
        }
        .tree .toggle-button {
            width: 16px;
            height: 16px;
            margin-left: -18px;
            display: inline-grid;
            place-content: center;
            background: none;
            border: none;
            transition: transform 200ms;
        }
        .tree .toggle-button.closed svg {
            transform: rotate(-90deg);
        }
        .tree .toggle-button svg {
            transform: rotate(0deg);
            width: 16px;
            height: 16px;
        }
        .tree .toggle-icon.empty {
            width: 5px;
            height: 5px;
            position: absolute;
            top: 50%;
            margin-top: -2px;
            margin-left: -13px;
        }
        .tree .tree-inner {
            border-radius: 4px;
        }
        .tree ul ul .tree-inner {
            padding-left: 32px;
        }
        .tree ul ul ul .tree-inner {
            padding-left: 48px;
        }
        .tree ul ul ul ul .tree-inner {
            padding-left: 64px;
        }
        .tree ul ul ul ul ul .tree-inner {
            padding-left: 72px;
        }
        .tree .tree-inner:hover {
            background: var(--gray-200);
        }
        .tree .tree-inner.active, .tree .tree-inner.active:hover {
            background: var(--tree-active-background);
            font-weight: bold;
        }
        .tree .tree-inner:focus-visible {
            outline: 1px solid var(--color-link);
            outline-offset: -1px;
        }
        .tree-details .toggle-icon {
            width: 16px;
            height: 16px;
            /* vertically center the button */
            position: absolute;
            top: 50%;
            margin-top: -9px;
            margin-left: 6px;
        }
        .badge-error {
            background: var(--background-error);
            color: var(--base-0, #FFF);
            padding: 1px 4px;
            font-size: 10px;
            font-weight: bold;
            vertical-align: middle;
        }
        .has-error {
            color: var(--color-error);
        }
        .errors h3 {
            color: var(--color-error);
        }
        .errors th {
            background: var(--background-error);
            color: var(--base-0, #FFF);
        }
        .errors .toggle-icon {
            background-color: var(--background-error);
        }
        h3 a, h3 a:hover, h3 a:focus {
            color: inherit;
            text-decoration: inherit;
        }
    </style>
{% endblock %}

{% block javascripts %}
    {{ parent() }}

    <script>
        window.addEventListener(\x27DOMContentLoaded\x27, () => {
            new SymfonyProfilerFormPanel();
        });

        class SymfonyProfilerFormPanel {
            #activeTreeItem;
            #activeTreePanel;
            #storage;
            #storageKey = \x27sf_toggle_data\x27;
            #togglerStates = {};

            constructor() {
                this.#storage = sessionStorage;
                this.#initTrees();
                this.#initTogglerButtons();
            }

            #initTrees() {
                const treeItems = document.querySelectorAll(\x27.tree .tree-inner\x27);
                treeItems.forEach((treeItem) => {
                    const targetId = treeItem.getAttribute(\x27data-tab-target-id\x27);

                    if (!document.getElementById(targetId)) {
                        throw `Tab target \${targetId} does not exist`;
                    }

                    treeItem.addEventListener(\x27click\x27, (e) => {
                        this.#selectTreeItem(treeItem);
                        this.#setRovingTabindex(treeItem);
                        treeItem.focus();

                        e.stopPropagation();
                        return false;
                    });

                    /* left/right/up/down/home/end move focus and selection through the tree */
                    /* (www.w3.org/WAI/ARIA/apg/patterns/treeview/#keyboardinteraction) */
                    treeItem.addEventListener(\x27keydown\x27, (e) => {
                        this.#handleTreeKeydown(e, treeItem);
                    });
                });

                if (treeItems.length > 0) {
                    this.#selectTreeItem(treeItems[0]);
                }
            };

            #selectTreeItem(treeItem) {
                const treePanelId = treeItem.getAttribute(\x27data-tab-target-id\x27);
                const treePanel = document.getElementById(treePanelId);

                if (!treePanel) {
                    throw `The tree panel \${treePanelId} does not exist`;
                }

                if (this.#activeTreeItem) {
                    this.#activeTreeItem.classList.remove(\x27active\x27);
                    this.#activeTreeItem.setAttribute(\x27aria-selected\x27, \x27false\x27);
                }

                if (this.#activeTreePanel) {
                    this.#activeTreePanel.classList.add(\x27hidden\x27);
                }

                treeItem.classList.add(\x27active\x27);
                treeItem.setAttribute(\x27aria-selected\x27, \x27true\x27);
                treePanel.classList.remove(\x27hidden\x27);

                this.#activeTreeItem = treeItem;
                this.#activeTreePanel = treePanel;
            }

            #hasChildren(treeItem) {
                return null !== this.#getChildrenGroup(treeItem);
            }

            #getChildrenGroup(treeItem) {
                return treeItem.parentElement.querySelector(\x27:scope > ul[role=group]\x27);
            }

            #isExpanded(treeItem) {
                const group = this.#getChildrenGroup(treeItem);

                return null !== group && !group.classList.contains(\x27hidden\x27);
            }

            #getParentTreeItem(treeItem) {
                const group = treeItem.closest(\x27ul[role=group]\x27);
                const parentLi = group ? group.closest(\x27li\x27) : null;

                return parentLi ? parentLi.querySelector(\x27:scope > .tree-inner\x27) : null;
            }

            #getVisibleTreeItems() {
                return Array.from(document.querySelectorAll(\x27.tree .tree-inner\x27)).filter((treeItem) => {
                    const group = treeItem.closest(\x27ul[role=group]\x27);

                    return !group || !group.classList.contains(\x27hidden\x27);
                });
            }

            #setRovingTabindex(treeItem) {
                document.querySelectorAll(\x27.tree .tree-inner\x27).forEach((item) => {
                    item.setAttribute(\x27tabindex\x27, item === treeItem ? \x270\x27 : \x27-1\x27);
                });
            }

            #handleTreeKeydown(e, treeItem) {
                const key = e.key;
                const visibleItems = this.#getVisibleTreeItems();
                const currentIndex = visibleItems.indexOf(treeItem);
                let newItem = null;

                if (\x27ArrowDown\x27 === key || \x27ArrowUp\x27 === key) {
                    e.preventDefault();
                    const newIndex = (currentIndex + (\x27ArrowDown\x27 === key ? 1 : -1) + visibleItems.length) % visibleItems.length;
                    newItem = visibleItems[newIndex];
                } else if (\x27ArrowRight\x27 === key) {
                    e.preventDefault();
                    if (this.#hasChildren(treeItem) && !this.#isExpanded(treeItem)) {
                        this.#expandToggler(treeItem.querySelector(\x27.toggle-button\x27));
                        newItem = treeItem;
                    } else if (this.#hasChildren(treeItem)) {
                        newItem = visibleItems[currentIndex + 1] || treeItem;
                    }
                } else if (\x27ArrowLeft\x27 === key) {
                    e.preventDefault();
                    if (this.#hasChildren(treeItem) && this.#isExpanded(treeItem)) {
                        this.#collapseToggler(treeItem.querySelector(\x27.toggle-button\x27));
                        newItem = treeItem;
                    } else {
                        newItem = this.#getParentTreeItem(treeItem) || treeItem;
                    }
                } else if (\x27Home\x27 === key) {
                    e.preventDefault();
                    newItem = visibleItems[0];
                } else if (\x27End\x27 === key) {
                    e.preventDefault();
                    newItem = visibleItems[visibleItems.length - 1];
                } else if (\x27 \x27 === key || \x27Enter\x27 === key) {
                    e.preventDefault();
                    this.#selectTreeItem(treeItem);

                    return;
                } else {
                    return;
                }

                if (newItem) {
                    this.#selectTreeItem(newItem);
                    this.#setRovingTabindex(newItem);
                    newItem.focus();
                }
            }

            #initTogglerButtons() {
                this.#togglerStates = this.#getTogglerStates();
                if (!this.#isObject(this.#togglerStates)) {
                    this.#togglerStates = {};
                }

                const buttons = document.querySelectorAll(\x27.toggle-button\x27);
                buttons.forEach((button) => {
                    const targetId = button.getAttribute(\x27data-toggle-target-id\x27);
                    const target = document.getElementById(targetId);

                    if (!target) {
                        throw `Toggle target \${targetId} does not exist`;
                    }

                    // correct the initial state of the button
                    if (target.classList.contains(\x27hidden\x27)) {
                        button.classList.add(\x27closed\x27);
                    }

                    button.addEventListener(\x27click\x27, (e) => {
                        this.#toggleToggler(button);

                        e.stopPropagation();
                        return false;
                    });

                    if (this.#togglerStates.hasOwnProperty(targetId)) {
                        // open or collapse based on stored data
                        if (0 === this.#togglerStates[targetId]) {
                            this.#collapseToggler(button);
                        } else {
                            this.#expandToggler(button);
                        }
                    }
                });
            };

            #isTogglerCollapsed(button) {
                return button.classList.contains(\x27closed\x27);
            }

            #isTogglerExpanded(button) {
                return !this.#isTogglerCollapsed(button);
            }

            #expandToggler(button) {
                const targetId = button.getAttribute(\x27data-toggle-target-id\x27);
                const target = document.getElementById(targetId);

                if (!target) {
                    throw \"Toggle target \" + targetId + \" does not exist\";
                }

                if (this.#isTogglerCollapsed(button)) {
                    button.classList.remove(\x27closed\x27);
                    target.classList.remove(\x27hidden\x27);
                    button.closest(\x27.tree-inner\x27)?.setAttribute(\x27aria-expanded\x27, \x27true\x27);

                    this.#togglerStates[targetId] = 1;
                    this.#saveTogglerStates();
                }
            }

            #collapseToggler(button) {
                const targetId = button.getAttribute(\x27data-toggle-target-id\x27);
                const target = document.getElementById(targetId);

                if (!target) {
                    throw `Toggle target \${targetId} does not exist`;
                }

                if (this.#isTogglerExpanded(button)) {
                    button.classList.add(\x27closed\x27);
                    target.classList.add(\x27hidden\x27);
                    button.closest(\x27.tree-inner\x27)?.setAttribute(\x27aria-expanded\x27, \x27false\x27);

                    this.#togglerStates[targetId] = 0;
                    this.#saveTogglerStates();
                }
            }

            #toggleToggler(button) {
                if (button.classList.contains(\x27closed\x27)) {
                    this.#expandToggler(button);
                } else {
                    this.#collapseToggler(button);
                }
            }

            #saveTogglerStates() {
                this.#storage.setItem(this.#storageKey, JSON.stringify(this.#togglerStates));
            }

            #getTogglerStates() {
                const data = this.#storage.getItem(this.#storageKey);

                if (null !== data) {
                    try {
                        return JSON.parse(data);
                    } catch(e) {
                    }
                }

                return {};
            }

            #isObject(variable) {
                return null !== variable && \x27object\x27 === typeof variable && !Array.isArray(variable);
            }
        }
    </script>
{% endblock %}

{% block panel %}
    <h2>Forms</h2>

    {% if collector.data.forms|length %}
        <div class=\"tree-wrapper\">
            <div id=\"tree-menu\" class=\"tree\">
                <ul role=\"tree\" aria-label=\"Forms\">
                {% for formName, formData in collector.data.forms %}
                    {{ _self.form_tree_entry(formName, formData, true, 1, collector.data.forms|length, loop.index, loop.first) }}
                {% endfor %}
                </ul>
            </div>

            <div id=\"tree-details-container\">
                {% for formName, formData in collector.data.forms %}
                    {{ _self.form_tree_details(formName, formData, collector.data.forms_by_hash, loop.first) }}
                {% endfor %}
            </div>
        </div>
    {% else %}
        <div class=\"empty empty-panel\">
            <p>No forms were submitted.</p>
        </div>
    {% endif %}
{% endblock %}

{% macro form_tree_entry(name, data, is_root, level, setsize, posinset, is_first) %}
    {% set has_error = data.errors is defined and data.errors|length > 0 %}
    {% set has_descendant_error = data.has_children_error|default(false) %}
    {% set is_expanded_initially = is_root or has_descendant_error %}
    <li role=\"none\">
        <div class=\"tree-inner\"
            role=\"treeitem\"
            tabindex=\"{{ is_first ? \x270\x27 : \x27-1\x27 }}\"
            aria-selected=\"{{ is_first ? \x27true\x27 : \x27false\x27 }}\"
            {% if data.children is not empty %}aria-expanded=\"{{ is_expanded_initially ? \x27true\x27 : \x27false\x27 }}\"{% endif %}
            data-tab-target-id=\"{{ data.id }}-details\"
            title=\"{{ name|default(\x27(no name)\x27) }}\"
            aria-level=\"{{ level }}\"
            aria-setsize=\"{{ setsize }}\"
            aria-posinset=\"{{ posinset }}\"
            aria-label=\"{{ name|default(\x27(no name)\x27) }}{% if has_error %}, {{ data.errors|length }} error{{ data.errors|length > 1 ? \x27s\x27 }}{% elseif has_descendant_error %}, contains errors{% endif %}\">
            {% if has_error %}
                <div class=\"badge-error\">{{ data.errors|length }}</div>
            {% endif %}

            {% if data.children is not empty %}
                <button class=\"toggle-button\" data-toggle-target-id=\"{{ data.id }}-children\" tabindex=\"-1\" aria-hidden=\"true\">
                    {{ source(\x27@WebProfiler/Icon/chevron-down.svg\x27) }}
                </button>
            {% else %}
                <div class=\"toggle-icon empty\"></div>
            {% endif %}

            <span {% if has_error or has_descendant_error %}class=\"has-error\"{% endif %}>
                {{ name|default(\x27(no name)\x27) }}
            </span>
        </div>

        {% if data.children is not empty %}
            <ul role=\"group\" id=\"{{ data.id }}-children\" {% if not is_expanded_initially %}class=\"hidden\"{% endif %}>
                {% for childName, childData in data.children %}
                    {{ _self.form_tree_entry(childName, childData, false, level + 1, data.children|length, loop.index, false) }}
                {% endfor %}
            </ul>
        {% endif %}
    </li>
{% endmacro %}

{% macro form_tree_details(name, data, forms_by_hash, show = false) %}
    <div class=\"tree-details{% if not show|default(false) %} hidden{% endif %}\" {% if data.id is defined %}id=\"{{ data.id }}-details\"{% endif %}>
        <h2>{{ name|default(\x27(no name)\x27) }}</h2>
        {% if data.type_class is defined %}
            <div class=\"form-type-class\">
                <span class=\"form-type-class-label\">Form type:</span>
                {{ profiler_dump(data.type_class) }}
            </div>
        {% endif %}

        {% set form_has_errors = data.errors ?? [] is not empty %}
        <div class=\"sf-tabs\">
            <div class=\"tab {{ form_has_errors ? \x27active\x27 : \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Errors</h3>

                <div class=\"tab-content\">
                    {{ _self.render_form_errors(data) }}
                </div>
            </div>

            <div class=\"tab {{ not form_has_errors ? \x27active\x27 }}\">
                <h3 class=\"tab-title\">Default Data</h3>

                <div class=\"tab-content\">
                    {{ _self.render_form_default_data(data) }}
                </div>
            </div>

            <div class=\"tab {{ (data.submitted_data ?? []) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Submitted Data</h3>

                <div class=\"tab-content\">
                    {{ _self.render_form_submitted_data(data) }}
                </div>
            </div>

            <div class=\"tab {{ (data.passed_options ?? []) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Passed Options</h3>

                <div class=\"tab-content\">
                    {{ _self.render_form_passed_options(data) }}
                </div>
            </div>

            <div class=\"tab {{ (data.resolved_options ?? []) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Resolved Options</h3>

                <div class=\"tab-content\">
                    {{ _self.render_form_resolved_options(data) }}
                </div>
            </div>

            <div class=\"tab {{ (data.view_vars ?? []) is empty ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">View Vars</h3>

                <div class=\"tab-content\">
                    {{ _self.render_form_view_variables(data) }}
                </div>
            </div>
        </div>
    </div>

    {% for childName, childData in data.children %}
        {{ _self.form_tree_details(childName, childData, forms_by_hash) }}
    {% endfor %}
{% endmacro %}

{% macro render_form_errors(data) %}
    {% if data.errors is defined and data.errors|length > 0 %}
        <div class=\"errors\">
            <table id=\"{{ data.id }}-errors\">
                <thead>
                <tr>
                    <th>Message</th>
                    <th>Origin</th>
                    <th>Cause</th>
                </tr>
                </thead>
                <tbody>
                {% for error in data.errors %}
                    <tr>
                        <td>{{ error.message }}</td>
                        <td>
                            {% if error.origin is empty %}
                                <em>This form.</em>
                            {% elseif forms_by_hash[error.origin] is not defined %}
                                <em>Unknown.</em>
                            {% else %}
                                {{ forms_by_hash[error.origin].name }}
                            {% endif %}
                        </td>
                        <td>
                            {% if error.trace %}
                                <span class=\"newline\">Caused by:</span>
                                {% for stacked in error.trace %}
                                    {{ profiler_dump(stacked) }}
                                {% endfor %}
                            {% else %}
                                <em>Unknown.</em>
                            {% endif %}
                        </td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
    {% else %}
        <div class=\"empty\">
            <p>This form has no errors.</p>
        </div>
    {% endif %}
{% endmacro %}

{% macro render_form_default_data(data) %}
    {% if data.default_data is defined %}
        <table>
            <thead>
            <tr>
                <th class=\"sf-profiler-form-col-property\">Property</th>
                <th>Value</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Model Format</th>
                <td>
                    {% if data.default_data.model is defined %}
                        {{ profiler_dump(data.default_data.seek(\x27model\x27)) }}
                    {% else %}
                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    {% endif %}
                </td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Normalized Format</th>
                <td>{{ profiler_dump(data.default_data.seek(\x27norm\x27)) }}</td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">View Format</th>
                <td>
                    {% if data.default_data.view is defined %}
                        {{ profiler_dump(data.default_data.seek(\x27view\x27)) }}
                    {% else %}
                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    {% endif %}
                </td>
            </tr>
            </tbody>
        </table>
    {% else %}
        <div class=\"empty\">
            <p>No default data defined.</p>
        </div>
    {% endif %}
{% endmacro %}

{% macro render_form_submitted_data(data) %}
    {% if data.submitted_data.norm is defined %}
        <table>
            <thead>
            <tr>
                <th class=\"sf-profiler-form-col-property\">Property</th>
                <th>Value</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th class=\"font-normal\" scope=\"row\">View Format</th>
                <td>
                    {% if data.submitted_data.view is defined %}
                        {{ profiler_dump(data.submitted_data.seek(\x27view\x27)) }}
                    {% else %}
                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    {% endif %}
                </td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Normalized Format</th>
                <td>{{ profiler_dump(data.submitted_data.seek(\x27norm\x27)) }}</td>
            </tr>
            <tr>
                <th class=\"font-normal\" scope=\"row\">Model Format</th>
                <td>
                    {% if data.submitted_data.model is defined %}
                        {{ profiler_dump(data.submitted_data.seek(\x27model\x27)) }}
                    {% else %}
                        <em class=\"font-normal text-muted\">same as normalized format</em>
                    {% endif %}
                </td>
            </tr>
            </tbody>
        </table>
    {% else %}
        <div class=\"empty\">
            <p>This form was not submitted.</p>
        </div>
    {% endif %}
{% endmacro %}

{% macro render_form_passed_options(data) %}
    {% if data.passed_options ?? [] is not empty %}
        <table>
            <thead>
            <tr>
                <th class=\"sf-profiler-form-col-property\">Option</th>
                <th>Passed Value</th>
                <th>Resolved Value</th>
            </tr>
            </thead>
            <tbody>
            {% for option, value in data.passed_options %}
                <tr>
                    <th>{{ option }}</th>
                    <td>{{ profiler_dump(value) }}</td>
                    <td>
                        {# values can be stubs #}
                        {% set option_value = (value.value is defined) ? value.value : value %}
                        {% set resolved_option_value = (data.resolved_options[option].value is defined)
                            ? data.resolved_options[option].value
                            : data.resolved_options[option] %}
                        {% if resolved_option_value == option_value %}
                            <em class=\"font-normal text-muted\">same as passed value</em>
                        {% else %}
                            {{ profiler_dump(data.resolved_options.seek(option)) }}
                        {% endif %}
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    {% else %}
        <div class=\"empty\">
            <p>No options were passed when constructing this form.</p>
        </div>
    {% endif %}
{% endmacro %}

{% macro render_form_resolved_options(data) %}
    <table>
        <thead>
        <tr>
            <th class=\"sf-profiler-form-col-property\">Option</th>
            <th>Value</th>
        </tr>
        </thead>
        <tbody>
        {% for option, value in data.resolved_options ?? [] %}
            <tr>
                <th scope=\"row\">{{ option }}</th>
                <td>{{ profiler_dump(value) }}</td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
{% endmacro %}

{% macro render_form_view_variables(data) %}
    <table>
        <thead>
        <tr>
            <th class=\"sf-profiler-form-col-property\">Variable</th>
            <th>Value</th>
        </tr>
        </thead>
        <tbody>
        {% for variable, value in data.view_vars ?? [] %}
            <tr>
                <th scope=\"row\">{{ variable }}</th>
                <td>{{ profiler_dump(value) }}</td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
{% endmacro %}
", "@WebProfiler/Collector/form.html.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\symfony\\web-profiler-bundle\\Resources\\views\\Collector\\form.html.twig");
    }
}
