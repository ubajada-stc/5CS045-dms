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

/* partials/nav.twig */
class __TwigTemplate_1ac2595bce8dec57e1f8c0b3c5b9b614 extends Template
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
        yield "<nav class=\"main-nav\">
    <ul>
        <li><a href=\"";
        // line 3
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dashboard"), "html", null, true);
        yield "\">Dashboard</a></li>

        ";
        // line 5
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 5) == "customer")) {
            // line 6
            yield "            <li><a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders"), "html", null, true);
            yield "\">My Orders</a></li>
            <li><a href=\"";
            // line 7
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("addresses"), "html", null, true);
            yield "\">My Addresses</a></li>
        ";
        }
        // line 9
        yield "
        ";
        // line 10
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 10) == "driver")) {
            // line 11
            yield "            <li><a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("deliveries"), "html", null, true);
            yield "\">My Deliveries</a></li>
            <li><a href=\"";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("availability"), "html", null, true);
            yield "\">Availability</a></li>
        ";
        }
        // line 14
        yield "
        ";
        // line 15
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 15) == "dispatcher")) {
            // line 16
            yield "            <li><a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders/pending"), "html", null, true);
            yield "\">Pending Orders</a></li>
            <li><a href=\"";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
            yield "\">All Orders</a></li>
            <li><a href=\"";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers"), "html", null, true);
            yield "\">Drivers</a></li>
            <li><a href=\"";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/customers"), "html", null, true);
            yield "\">Customers</a></li>
        ";
        }
        // line 21
        yield "
        <li><a href=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\">Profile</a></li>
        <li><a href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("logout"), "html", null, true);
        yield "\">Logout</a></li>
    </ul>
</nav>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/nav.twig";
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
        return array (  108 => 23,  104 => 22,  101 => 21,  96 => 19,  92 => 18,  88 => 17,  83 => 16,  81 => 15,  78 => 14,  73 => 12,  68 => 11,  66 => 10,  63 => 9,  58 => 7,  53 => 6,  51 => 5,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<nav class=\"main-nav\">
    <ul>
        <li><a href=\"{{ url('dashboard') }}\">Dashboard</a></li>

        {% if current_user.role == 'customer' %}
            <li><a href=\"{{ url('orders') }}\">My Orders</a></li>
            <li><a href=\"{{ url('addresses') }}\">My Addresses</a></li>
        {% endif %}

        {% if current_user.role == 'driver' %}
            <li><a href=\"{{ url('deliveries') }}\">My Deliveries</a></li>
            <li><a href=\"{{ url('availability') }}\">Availability</a></li>
        {% endif %}

        {% if current_user.role == 'dispatcher' %}
            <li><a href=\"{{ url('dispatcher/orders/pending') }}\">Pending Orders</a></li>
            <li><a href=\"{{ url('dispatcher/orders') }}\">All Orders</a></li>
            <li><a href=\"{{ url('dispatcher/drivers') }}\">Drivers</a></li>
            <li><a href=\"{{ url('dispatcher/customers') }}\">Customers</a></li>
        {% endif %}

        <li><a href=\"{{ url('profile') }}\">Profile</a></li>
        <li><a href=\"{{ url('logout') }}\">Logout</a></li>
    </ul>
</nav>
", "partials/nav.twig", "C:\\wamp64\\www\\dms\\src\\Views\\partials\\nav.twig");
    }
}
