<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* partials/flash-messages.twig */
class __TwigTemplate_d9c1c195de53d6d4f6a246bca7daed9f extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "success", [], "any", false, false, false, 1)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    <div class=\"alert alert-success\">
        ";
            // line 3
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "success", [], "any", false, false, false, 3), "html", null, true);
            yield "
    </div>
";
        }
        // line 6
        yield "
";
        // line 7
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "error", [], "any", false, false, false, 7)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 8
            yield "    <div class=\"alert alert-error\">
        ";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "error", [], "any", false, false, false, 9), "html", null, true);
            yield "
    </div>
";
        }
        // line 12
        yield "
";
        // line 13
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "info", [], "any", false, false, false, 13)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "    <div class=\"alert alert-info\">
        ";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "info", [], "any", false, false, false, 15), "html", null, true);
            yield "
    </div>
";
        }
        // line 18
        yield "
";
        // line 19
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "warning", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "    <div class=\"alert alert-warning\">
        ";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["flash"] ?? null), "warning", [], "any", false, false, false, 21), "html", null, true);
            yield "
    </div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/flash-messages.twig";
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
    public function getDebugInfo(): array
    {
        return array (  89 => 21,  86 => 20,  84 => 19,  81 => 18,  75 => 15,  72 => 14,  70 => 13,  67 => 12,  61 => 9,  58 => 8,  56 => 7,  53 => 6,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if flash.success %}
    <div class=\"alert alert-success\">
        {{ flash.success }}
    </div>
{% endif %}

{% if flash.error %}
    <div class=\"alert alert-error\">
        {{ flash.error }}
    </div>
{% endif %}

{% if flash.info %}
    <div class=\"alert alert-info\">
        {{ flash.info }}
    </div>
{% endif %}

{% if flash.warning %}
    <div class=\"alert alert-warning\">
        {{ flash.warning }}
    </div>
{% endif %}
", "partials/flash-messages.twig", "C:\\wamp64\\www\\dms\\src\\Views\\partials\\flash-messages.twig");
    }
}
