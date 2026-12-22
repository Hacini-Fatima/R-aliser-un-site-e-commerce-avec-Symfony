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

/* @WebProfiler/Collector/workflow.html.twig */
class __TwigTemplate_a7373998e596e1bf2cc3187272c49b17 extends Template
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
            'stylesheets' => [$this, 'block_stylesheets'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Collector/workflow.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Collector/workflow.html.twig"));

        $this->parent = $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <style>
        :root {
            --workflow-dialog-background: var(--gray-200);
        }
        .theme-dark {
            --workflow-dialog-background: var(--gray-900);
        }

        dialog {
            background: var(--workflow-dialog-background);
            border: none;
            border-radius: 6px;
            box-shadow: var(--settings-modal-shadow);
            max-width: 94%;
            width: 1200px;
        }

        dialog::backdrop {
            background: linear-gradient(
                45deg,
                rgb(18, 18, 20, 0.4),
                rgb(17, 17, 20, 0.8)
            );
        }

        dialog[open] {
            animation: scale 0.3s ease normal;
        }

        dialog[open]::backdrop {
            animation: backdrop 0.3s ease normal;
        }

        dialog.hide {
            animation-direction: reverse;
        }

        dialog h2 {
            box-shadow: none !important;
            color: var(--page-color);
            font-size: 18px;
            margin: 0 0 .5em;
        }

        dialog i.cancel {
            cursor: pointer;
            padding: 0 5px;
            float: right;
        }

        dialog table {
            background: var(--page-background);
            border-collapse: collapse;
            border-radius: 4px;
            box-shadow: inset 0 0 0 1px var(--table-border-color);
            color: var(--page-color);
            margin: 0 0 1em 0;
            margin-bottom: 1em;
            padding: 0;
        }

        dialog table tr {
            border: 1px solid var(--table-border-color);
            padding: .35em;
        }

        dialog table th,
        dialog table td {
            border: 1px solid var(--table-border-color);
            padding: .625em;
            text-align: left;
            word-wrap: break-word;
        }

        dialog table thead th {
            background: var(--table-header);
            border-top-left-radius: 4px;
            border-top-right-radius: 4px;
            font-size: .85em;
        }

        dialog .dialog-buttons {
            display: none;
        }

        /* Mermaid adds the tooltip to the body, but its styles only apply inside the diagram */
        .mermaidTooltip {
            background: var(--page-background);
            border: 1px solid var(--table-border-color);
            border-radius: 4px;
            box-shadow: var(--settings-modal-shadow);
            color: var(--page-color);
            max-width: 400px;
            padding: 4px 8px;
            pointer-events: none;
            position: absolute;
            transform: translateX(-50%);
            white-space: pre-line;
            z-index: 100;
        }

        @keyframes scale {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        @keyframes backdrop {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 118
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

        // line 119
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 119, $this->source); })()), "callsCount", [], "any", false, false, false, 119) > 0)) {
            // line 120
            yield "        ";
            $context["icon"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 121
                yield "            ";
                yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/workflow.svg");
                yield "
            <span class=\"sf-toolbar-value\">";
                // line 122
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 122, $this->source); })()), "callsCount", [], "any", false, false, false, 122), "html", null, true);
                yield "</span>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 124
            yield "        ";
            $context["text"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 125
                yield "            <div class=\"sf-toolbar-info-piece\">
                <b>Workflow Calls</b>
                <span>";
                // line 127
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 127, $this->source); })()), "callsCount", [], "any", false, false, false, 127), "html", null, true);
                yield "</span>
            </div>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 130
            yield "
        ";
            // line 131
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@WebProfiler/Profiler/toolbar_item.html.twig", ["link" => (isset($context["profiler_url"]) || array_key_exists("profiler_url", $context) ? $context["profiler_url"] : (function () { throw new RuntimeError('Variable "profiler_url" does not exist.', 131, $this->source); })())]);
            yield "
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 135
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

        // line 136
        yield "    <span class=\"label ";
        yield (string) (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 136, $this->source); })()), "workflows", [], "any", false, false, false, 136)) == 0)) ? ("disabled") : (""));
        yield "\">
        <span class=\"icon\" aria-hidden=\"true\">
            ";
        // line 138
        yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/workflow.svg");
        yield "
        </span>
        <strong>Workflow</strong>
    </span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 144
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

        // line 145
        yield "    <h2>Workflow</h2>

    ";
        // line 147
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 147, $this->source); })()), "workflows", [], "any", false, false, false, 147)) == 0)) {
            // line 148
            yield "        <div class=\"empty empty-panel\">
            <p>There are no workflows configured.</p>
        </div>
    ";
        } else {
            // line 152
            yield "        <script>
            ";
            // line 153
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
                    primaryTextColor: isDarkMode ? \x27#fff\x27 : \x27#000\x27,
                    primaryBorderColor: isDarkMode ? \x27steelblue\x27 : \x27lightsteelblue\x27,
                    lineColor: isDarkMode ? \x27#939393\x27 : \x27#d4d4d4\x27,
                    secondaryColor: isDarkMode ? \x27lightyellow\x27 : \x27lightyellow\x27,
                    tertiaryColor: isDarkMode ? \x27lightSalmon\x27 : \x27lightSalmon\x27,
                }
            });

            ";
            // line 175
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 175, $this->source); })()), "workflows", [], "any", false, false, false, 175));
            foreach ($context['_seq'] as $context["name"] => $context["data"]) {
                // line 176
                yield "                window.showNodeDetails";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 176, $this->source); })()), "hash", [$context["name"]], "method", false, false, false, 176), "html", null, true);
                yield " = function (node) {
                    const map = ";
                // line 177
                yield (string) json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["data"], "listeners", [], "any", false, false, false, 177), Twig\Extension\CoreExtension::constant("JSON_HEX_TAG"));
                yield ";
                    showNodeDetails(node, map);
                };
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['name'], $context['data'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 181
            yield "
            const showNodeDetails = function (node, map) {
                if (!map[node]) {
                    return;
                }

                const dialog = document.getElementById(\x27detailsDialog\x27);

                dialog.querySelector(\x27tbody\x27).innerHTML = \x27\x27;
                for (const [eventName, listeners] of Object.entries(map[node])) {
                    listeners.forEach(listener => {
                        const row = document.createElement(\x27tr\x27);

                        const eventNameCode = document.createElement(\x27code\x27);
                        eventNameCode.textContent = eventName;

                        const eventNameCell = document.createElement(\x27td\x27);
                        eventNameCell.appendChild(eventNameCode);
                        row.appendChild(eventNameCell);

                        const listenerDetailsCell = document.createElement(\x27td\x27);
                        row.appendChild(listenerDetailsCell);

                        let listenerDetails;
                        const listenerDetailsCode = document.createElement(\x27code\x27);
                        listenerDetailsCode.textContent = listener.title;
                        if (listener.file) {
                            const link = document.createElement(\x27a\x27);
                            link.href = listener.file;
                            link.appendChild(listenerDetailsCode);
                            listenerDetails = link;
                        } else {
                            listenerDetails = listenerDetailsCode;
                        }
                        listenerDetailsCell.appendChild(listenerDetails);

                        if (typeof listener.guardExpressions === \x27object\x27) {
                            listenerDetailsCell.appendChild(document.createElement(\x27br\x27));

                            const guardExpressionsWrapper = document.createElement(\x27span\x27);
                            guardExpressionsWrapper.appendChild(document.createTextNode(\x27guard expressions: \x27));

                            listener.guardExpressions.forEach((expression, index) => {
                                if (index > 0) {
                                    guardExpressionsWrapper.appendChild(document.createTextNode(\x27, \x27));
                                }

                                const expressionCode = document.createElement(\x27code\x27);
                                expressionCode.textContent = expression;
                                guardExpressionsWrapper.appendChild(expressionCode);
                            });

                            listenerDetailsCell.appendChild(guardExpressionsWrapper);
                        }

                        dialog.querySelector(\x27tbody\x27).appendChild(row);
                    });
                };

                if (dialog.dataset.processed) {
                    dialog.showModal();
                    return;
                }

                dialog.addEventListener(\x27click\x27, (e) => {
                    const rect = dialog.getBoundingClientRect();

                    const inDialog =
                        rect.top <= e.clientY &&
                        e.clientY <= rect.top + rect.height &&
                        rect.left <= e.clientX &&
                        e.clientX <= rect.left + rect.width;

                    !inDialog && dialog.close();
                });

                dialog.querySelectorAll(\x27.cancel\x27).forEach(elt => {
                    elt.addEventListener(\x27click\x27, () => dialog.close());
                });

                dialog.showModal();

                dialog.dataset.processed = true;
            };
            // We do not load all mermaid diagrams at once, but only when the tab is opened
            // This is because mermaid diagrams are in a tab, and cannot be rendered with a
            // \"good size\" if they are not visible
            document.addEventListener(\x27DOMContentLoaded\x27, () => {
                document.querySelectorAll(\x27.tab\x27).forEach((el) => {
                    const observer = new MutationObserver(() => {
                        if (!el.classList.contains(\x27block\x27)) {
                            return;
                        }
                        const mEl = el.querySelector(\x27.sf-mermaid\x27);
                        if (mEl.dataset.processed) {
                            return;
                        }
                        mermaid.run({
                            nodes: [mEl],
                        });
                    });
                    observer.observe(el, { attributeFilter: [\x27class\x27] });
                });
            });
        </script>

        <div class=\"sf-tabs js-tabs\">
            ";
            // line 288
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 288, $this->source); })()), "workflows", [], "any", false, false, false, 288));
            foreach ($context['_seq'] as $context["name"] => $context["data"]) {
                // line 289
                yield "                <div class=\"tab\">
                    <h2 class=\"tab-title\">";
                // line 290
                yield (string) $this->escaper->escape($context["name"], "html", null, true);
                if ((($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["data"], "calls", [], "any", false, false, false, 290))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield " (";
                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["data"], "calls", [], "any", false, false, false, 290)), "html", null, true);
                    yield ")";
                }
                yield "</h2>

                    <div class=\"tab-content\">
                        ";
                // line 293
                if ((($tmp = (((CoreExtension::getAttribute($this->env, $this->source, $context["data"], "description", [], "any", true, true, false, 293) &&  !(null === ($_v0 = CoreExtension::getAttribute($this->env, $this->source, $context["data"], "description", [], "any", false, false, false, 293))))) ? ([$_v0, $_v0 = null][0]) : (null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 294
                    yield "                            <p class=\"text-muted\">";
                    yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["data"], "description", [], "any", false, false, false, 294), "html", null, true));
                    yield "</p>
                        ";
                }
                // line 296
                yield "
                        <h3>Definition</h3>
                        <pre class=\"sf-mermaid\">
                            ";
                // line 299
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["data"], "dump", [], "any", false, false, false, 299), "html", null, true);
                yield "
                            ";
                // line 300
                $context["descriptions"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["data"], "descriptions", [], "any", true, true, false, 300) &&  !(null === ($_v1 = CoreExtension::getAttribute($this->env, $this->source, $context["data"], "descriptions", [], "any", false, false, false, 300))))) ? ([$_v1, $_v1 = null][0]) : ([]));
                // line 301
                yield "                            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::keys(Twig\Extension\CoreExtension::merge(CoreExtension::getAttribute($this->env, $this->source, $context["data"], "listeners", [], "any", false, false, false, 301), (isset($context["descriptions"]) || array_key_exists("descriptions", $context) ? $context["descriptions"] : (function () { throw new RuntimeError('Variable "descriptions" does not exist.', 301, $this->source); })()))));
                foreach ($context['_seq'] as $context["_key"] => $context["nodeId"]) {
                    // line 302
                    yield "                                ";
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["descriptions"] ?? null), $context["nodeId"], [], "array", true, true, false, 302)) {
                        // line 303
                        yield "                                    ";
                        // line 304
                        yield "                                    click ";
                        yield (string) $this->escaper->escape($context["nodeId"], "html", null, true);
                        yield " showNodeDetails";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 304, $this->source); })()), "hash", [$context["name"]], "method", false, false, false, 304), "html", null, true);
                        yield " \"";
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, (isset($context["descriptions"]) || array_key_exists("descriptions", $context) ? $context["descriptions"] : (function () { throw new RuntimeError('Variable "descriptions" does not exist.', 304, $this->source); })()), $context["nodeId"], [], "array", false, false, false, 304), ["#" => "#35;", "\"" => "#quot;", "&" => "#amp;", "<" => "#lt;", ">" => "#gt;"]), "html", null, true);
                        yield "\"
                                ";
                    } else {
                        // line 306
                        yield "                                    click ";
                        yield (string) $this->escaper->escape($context["nodeId"], "html", null, true);
                        yield " showNodeDetails";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 306, $this->source); })()), "hash", [$context["name"]], "method", false, false, false, 306), "html", null, true);
                        yield "
                                ";
                    }
                    // line 308
                    yield "                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['nodeId'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 309
                yield "                        </pre>
                        <a href=\"";
                // line 310
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 310, $this->source); })()), "buildMermaidLiveLink", [$context["name"]], "method", false, false, false, 310), "html", null, true);
                yield "\">View on mermaid.live</a>

                        <h3>Calls</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Call</th>
                                    <th>Args</th>
                                    <th>Return</th>
                                    <th>Exception</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                ";
                // line 325
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["data"], "calls", [], "any", false, false, false, 325));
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
                foreach ($context['_seq'] as $context["_key"] => $context["call"]) {
                    // line 326
                    yield "                                    <tr>
                                        <td class=\"font-normal text-small text-muted nowrap\">";
                    // line 327
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 327), "html", null, true);
                    yield "</td>
                                        <td>
                                            <code>";
                    // line 329
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["call"], "method", [], "any", false, false, false, 329), "html", null, true);
                    yield "()</code>
                                            ";
                    // line 330
                    if ((($tmp = (((CoreExtension::getAttribute($this->env, $this->source, $context["call"], "previousMarking", [], "any", true, true, false, 330) &&  !(null === ($_v2 = CoreExtension::getAttribute($this->env, $this->source, $context["call"], "previousMarking", [], "any", false, false, false, 330))))) ? ([$_v2, $_v2 = null][0]) : (null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 331
                        yield "                                                <hr />
                                                Previous marking:
                                                ";
                        // line 333
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "previousMarking", [], "any", false, false, false, 333));
                        yield "
                                            ";
                    }
                    // line 335
                    yield "                                        </td>
                                        <td>
                                            ";
                    // line 337
                    yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "args", [], "any", false, false, false, 337));
                    yield "
                                        </td>
                                        <td>
                                            ";
                    // line 340
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["call"], "return", [], "any", true, true, false, 340)) {
                        // line 341
                        yield "                                                ";
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["call"], "return", [], "any", false, false, false, 341) === true)) {
                            // line 342
                            yield "                                                    <code>true</code>
                                                ";
                        } elseif ((CoreExtension::getAttribute($this->env, $this->source,                         // line 343
$context["call"], "return", [], "any", false, false, false, 343) === false)) {
                            // line 344
                            yield "                                                    <code>false</code>
                                                ";
                        } else {
                            // line 346
                            yield "                                                    ";
                            yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "return", [], "any", false, false, false, 346));
                            yield "
                                                ";
                        }
                        // line 348
                        yield "                                            ";
                    }
                    // line 349
                    yield "                                        </td>
                                        <td>
                                            ";
                    // line 351
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["call"], "exception", [], "any", true, true, false, 351)) {
                        // line 352
                        yield "                                                ";
                        yield (string) $this->extensions['Symfony\Bundle\WebProfilerBundle\Twig\WebProfilerExtension']->dumpData($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "exception", [], "any", false, false, false, 352));
                        yield "
                                            ";
                    }
                    // line 354
                    yield "                                        </td>
                                        <td>
                                            ";
                    // line 356
                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%0.2f ms", CoreExtension::getAttribute($this->env, $this->source, $context["call"], "duration", [], "any", false, false, false, 356)), "html", null, true);
                    yield "
                                        </td>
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
                unset($context['_seq'], $context['_key'], $context['call'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 360
                yield "                            </tbody>
                        </table>
                    </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['name'], $context['data'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 365
            yield "        </div>
    ";
        }
        // line 367
        yield "
    <dialog id=\"detailsDialog\" aria-labelledby=\"workflow-dialog-title\">
        <h2 id=\"workflow-dialog-title\">
            Event listeners
            <i class=\"cancel\">×</i>
        </h2>

        <table>
            <thead>
                <tr>
                    <th>event</th>
                    <th>listener</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <footer class=\"dialog-buttons\">
            <small><i>⌨</i> <kbd>esc</kbd></small>
            <button class=\"btn btn-sm cancel\">Close</button>
        </footer>
    </dialog>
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
        return "@WebProfiler/Collector/workflow.html.twig";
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
        return array (  703 => 367,  699 => 365,  688 => 360,  669 => 356,  665 => 354,  659 => 352,  657 => 351,  653 => 349,  650 => 348,  644 => 346,  640 => 344,  638 => 343,  635 => 342,  632 => 341,  630 => 340,  624 => 337,  620 => 335,  615 => 333,  611 => 331,  609 => 330,  605 => 329,  600 => 327,  597 => 326,  580 => 325,  562 => 310,  559 => 309,  552 => 308,  544 => 306,  534 => 304,  532 => 303,  529 => 302,  524 => 301,  522 => 300,  518 => 299,  513 => 296,  507 => 294,  505 => 293,  494 => 290,  491 => 289,  487 => 288,  378 => 181,  367 => 177,  362 => 176,  358 => 175,  333 => 153,  330 => 152,  324 => 148,  322 => 147,  318 => 145,  305 => 144,  289 => 138,  283 => 136,  270 => 135,  256 => 131,  253 => 130,  246 => 127,  242 => 125,  239 => 124,  233 => 122,  228 => 121,  225 => 120,  222 => 119,  209 => 118,  84 => 4,  71 => 3,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@WebProfiler/Profiler/layout.html.twig\x27 %}

{% block stylesheets %}
    {{ parent() }}
    <style>
        :root {
            --workflow-dialog-background: var(--gray-200);
        }
        .theme-dark {
            --workflow-dialog-background: var(--gray-900);
        }

        dialog {
            background: var(--workflow-dialog-background);
            border: none;
            border-radius: 6px;
            box-shadow: var(--settings-modal-shadow);
            max-width: 94%;
            width: 1200px;
        }

        dialog::backdrop {
            background: linear-gradient(
                45deg,
                rgb(18, 18, 20, 0.4),
                rgb(17, 17, 20, 0.8)
            );
        }

        dialog[open] {
            animation: scale 0.3s ease normal;
        }

        dialog[open]::backdrop {
            animation: backdrop 0.3s ease normal;
        }

        dialog.hide {
            animation-direction: reverse;
        }

        dialog h2 {
            box-shadow: none !important;
            color: var(--page-color);
            font-size: 18px;
            margin: 0 0 .5em;
        }

        dialog i.cancel {
            cursor: pointer;
            padding: 0 5px;
            float: right;
        }

        dialog table {
            background: var(--page-background);
            border-collapse: collapse;
            border-radius: 4px;
            box-shadow: inset 0 0 0 1px var(--table-border-color);
            color: var(--page-color);
            margin: 0 0 1em 0;
            margin-bottom: 1em;
            padding: 0;
        }

        dialog table tr {
            border: 1px solid var(--table-border-color);
            padding: .35em;
        }

        dialog table th,
        dialog table td {
            border: 1px solid var(--table-border-color);
            padding: .625em;
            text-align: left;
            word-wrap: break-word;
        }

        dialog table thead th {
            background: var(--table-header);
            border-top-left-radius: 4px;
            border-top-right-radius: 4px;
            font-size: .85em;
        }

        dialog .dialog-buttons {
            display: none;
        }

        /* Mermaid adds the tooltip to the body, but its styles only apply inside the diagram */
        .mermaidTooltip {
            background: var(--page-background);
            border: 1px solid var(--table-border-color);
            border-radius: 4px;
            box-shadow: var(--settings-modal-shadow);
            color: var(--page-color);
            max-width: 400px;
            padding: 4px 8px;
            pointer-events: none;
            position: absolute;
            transform: translateX(-50%);
            white-space: pre-line;
            z-index: 100;
        }

        @keyframes scale {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        @keyframes backdrop {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
{% endblock %}

{% block toolbar %}
    {% if collector.callsCount > 0 %}
        {% set icon %}
            {{ source(\x27@WebProfiler/Icon/workflow.svg\x27) }}
            <span class=\"sf-toolbar-value\">{{ collector.callsCount }}</span>
        {% endset %}
        {% set text %}
            <div class=\"sf-toolbar-info-piece\">
                <b>Workflow Calls</b>
                <span>{{ collector.callsCount }}</span>
            </div>
        {% endset %}

        {{ include(\x27@WebProfiler/Profiler/toolbar_item.html.twig\x27, {link: profiler_url}) }}
    {% endif %}
{% endblock %}

{% block menu %}
    <span class=\"label {{ collector.workflows|length == 0 ? \x27disabled\x27 }}\">
        <span class=\"icon\" aria-hidden=\"true\">
            {{ source(\x27@WebProfiler/Icon/workflow.svg\x27) }}
        </span>
        <strong>Workflow</strong>
    </span>
{% endblock %}

{% block panel %}
    <h2>Workflow</h2>

    {% if collector.workflows|length == 0 %}
        <div class=\"empty empty-panel\">
            <p>There are no workflows configured.</p>
        </div>
    {% else %}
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
                    primaryTextColor: isDarkMode ? \x27#fff\x27 : \x27#000\x27,
                    primaryBorderColor: isDarkMode ? \x27steelblue\x27 : \x27lightsteelblue\x27,
                    lineColor: isDarkMode ? \x27#939393\x27 : \x27#d4d4d4\x27,
                    secondaryColor: isDarkMode ? \x27lightyellow\x27 : \x27lightyellow\x27,
                    tertiaryColor: isDarkMode ? \x27lightSalmon\x27 : \x27lightSalmon\x27,
                }
            });

            {% for name, data in collector.workflows %}
                window.showNodeDetails{{ collector.hash(name) }} = function (node) {
                    const map = {{ data.listeners|json_encode(constant(\x27JSON_HEX_TAG\x27))|raw }};
                    showNodeDetails(node, map);
                };
            {% endfor %}

            const showNodeDetails = function (node, map) {
                if (!map[node]) {
                    return;
                }

                const dialog = document.getElementById(\x27detailsDialog\x27);

                dialog.querySelector(\x27tbody\x27).innerHTML = \x27\x27;
                for (const [eventName, listeners] of Object.entries(map[node])) {
                    listeners.forEach(listener => {
                        const row = document.createElement(\x27tr\x27);

                        const eventNameCode = document.createElement(\x27code\x27);
                        eventNameCode.textContent = eventName;

                        const eventNameCell = document.createElement(\x27td\x27);
                        eventNameCell.appendChild(eventNameCode);
                        row.appendChild(eventNameCell);

                        const listenerDetailsCell = document.createElement(\x27td\x27);
                        row.appendChild(listenerDetailsCell);

                        let listenerDetails;
                        const listenerDetailsCode = document.createElement(\x27code\x27);
                        listenerDetailsCode.textContent = listener.title;
                        if (listener.file) {
                            const link = document.createElement(\x27a\x27);
                            link.href = listener.file;
                            link.appendChild(listenerDetailsCode);
                            listenerDetails = link;
                        } else {
                            listenerDetails = listenerDetailsCode;
                        }
                        listenerDetailsCell.appendChild(listenerDetails);

                        if (typeof listener.guardExpressions === \x27object\x27) {
                            listenerDetailsCell.appendChild(document.createElement(\x27br\x27));

                            const guardExpressionsWrapper = document.createElement(\x27span\x27);
                            guardExpressionsWrapper.appendChild(document.createTextNode(\x27guard expressions: \x27));

                            listener.guardExpressions.forEach((expression, index) => {
                                if (index > 0) {
                                    guardExpressionsWrapper.appendChild(document.createTextNode(\x27, \x27));
                                }

                                const expressionCode = document.createElement(\x27code\x27);
                                expressionCode.textContent = expression;
                                guardExpressionsWrapper.appendChild(expressionCode);
                            });

                            listenerDetailsCell.appendChild(guardExpressionsWrapper);
                        }

                        dialog.querySelector(\x27tbody\x27).appendChild(row);
                    });
                };

                if (dialog.dataset.processed) {
                    dialog.showModal();
                    return;
                }

                dialog.addEventListener(\x27click\x27, (e) => {
                    const rect = dialog.getBoundingClientRect();

                    const inDialog =
                        rect.top <= e.clientY &&
                        e.clientY <= rect.top + rect.height &&
                        rect.left <= e.clientX &&
                        e.clientX <= rect.left + rect.width;

                    !inDialog && dialog.close();
                });

                dialog.querySelectorAll(\x27.cancel\x27).forEach(elt => {
                    elt.addEventListener(\x27click\x27, () => dialog.close());
                });

                dialog.showModal();

                dialog.dataset.processed = true;
            };
            // We do not load all mermaid diagrams at once, but only when the tab is opened
            // This is because mermaid diagrams are in a tab, and cannot be rendered with a
            // \"good size\" if they are not visible
            document.addEventListener(\x27DOMContentLoaded\x27, () => {
                document.querySelectorAll(\x27.tab\x27).forEach((el) => {
                    const observer = new MutationObserver(() => {
                        if (!el.classList.contains(\x27block\x27)) {
                            return;
                        }
                        const mEl = el.querySelector(\x27.sf-mermaid\x27);
                        if (mEl.dataset.processed) {
                            return;
                        }
                        mermaid.run({
                            nodes: [mEl],
                        });
                    });
                    observer.observe(el, { attributeFilter: [\x27class\x27] });
                });
            });
        </script>

        <div class=\"sf-tabs js-tabs\">
            {% for name, data in collector.workflows %}
                <div class=\"tab\">
                    <h2 class=\"tab-title\">{{ name }}{% if data.calls|length %} ({{ data.calls|length }}){% endif %}</h2>

                    <div class=\"tab-content\">
                        {% if data.description ?? null %}
                            <p class=\"text-muted\">{{ data.description|nl2br }}</p>
                        {% endif %}

                        <h3>Definition</h3>
                        <pre class=\"sf-mermaid\">
                            {{ data.dump }}
                            {% set descriptions = data.descriptions ?? [] %}
                            {% for nodeId in data.listeners|merge(descriptions)|keys %}
                                {% if descriptions[nodeId] is defined %}
                                    {# Mermaid sanitizes tooltips as HTML but displays them as text, so special characters are written as Mermaid entities #}
                                    click {{ nodeId }} showNodeDetails{{ collector.hash(name) }} \"{{ descriptions[nodeId]|replace({\x27#\x27: \x27#35;\x27, \x27\"\x27: \x27#quot;\x27, \x27&\x27: \x27#amp;\x27, \x27<\x27: \x27#lt;\x27, \x27>\x27: \x27#gt;\x27}) }}\"
                                {% else %}
                                    click {{ nodeId }} showNodeDetails{{ collector.hash(name) }}
                                {% endif %}
                            {% endfor %}
                        </pre>
                        <a href=\"{{ collector.buildMermaidLiveLink(name) }}\">View on mermaid.live</a>

                        <h3>Calls</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Call</th>
                                    <th>Args</th>
                                    <th>Return</th>
                                    <th>Exception</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% for call in data.calls %}
                                    <tr>
                                        <td class=\"font-normal text-small text-muted nowrap\">{{ loop.index }}</td>
                                        <td>
                                            <code>{{ call.method }}()</code>
                                            {% if call.previousMarking ?? null %}
                                                <hr />
                                                Previous marking:
                                                {{ profiler_dump(call.previousMarking) }}
                                            {% endif %}
                                        </td>
                                        <td>
                                            {{ profiler_dump(call.args) }}
                                        </td>
                                        <td>
                                            {% if call.return is defined %}
                                                {% if call.return is same as true %}
                                                    <code>true</code>
                                                {% elseif call.return is same as false %}
                                                    <code>false</code>
                                                {% else %}
                                                    {{ profiler_dump(call.return) }}
                                                {% endif %}
                                            {% endif %}
                                        </td>
                                        <td>
                                            {% if call.exception is defined %}
                                                {{ profiler_dump(call.exception) }}
                                            {% endif %}
                                        </td>
                                        <td>
                                            {{ \x27%0.2f ms\x27|format(call.duration) }}
                                        </td>
                                    </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                </div>
            {% endfor %}
        </div>
    {% endif %}

    <dialog id=\"detailsDialog\" aria-labelledby=\"workflow-dialog-title\">
        <h2 id=\"workflow-dialog-title\">
            Event listeners
            <i class=\"cancel\">×</i>
        </h2>

        <table>
            <thead>
                <tr>
                    <th>event</th>
                    <th>listener</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <footer class=\"dialog-buttons\">
            <small><i>⌨</i> <kbd>esc</kbd></small>
            <button class=\"btn btn-sm cancel\">Close</button>
        </footer>
    </dialog>
{% endblock %}
", "@WebProfiler/Collector/workflow.html.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\symfony\\web-profiler-bundle\\Resources\\views\\Collector\\workflow.html.twig");
    }
}
