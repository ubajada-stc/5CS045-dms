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
        // line 2
        yield "<nav class=\"hidden md:flex items-center gap-6\">
    <ul class=\"flex items-center gap-6 m-0 p-0 list-none\">
        <li><a href=\"";
        // line 4
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dashboard"), "html", null, true);
        yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Dashboard</a></li>

        ";
        // line 6
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 6) == "customer")) {
            // line 7
            yield "            <li><a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">My Orders</a></li>
            <li><a href=\"";
            // line 8
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("addresses"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">My Addresses</a></li>
        ";
        }
        // line 10
        yield "
        ";
        // line 11
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 11) == "driver")) {
            // line 12
            yield "            <li><a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("deliveries"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">My Deliveries</a></li>
            <li><a href=\"";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("availability"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Availability</a></li>
        ";
        }
        // line 15
        yield "
        ";
        // line 16
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 16) == "dispatcher")) {
            // line 17
            yield "            <li><a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders/pending"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Pending Orders</a></li>
            <li><a href=\"";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">All Orders</a></li>
            <li><a href=\"";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Drivers</a></li>
            <li><a href=\"";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/customers"), "html", null, true);
            yield "\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Customers</a></li>
        ";
        }
        // line 22
        yield "
        ";
        // line 24
        yield "        <li class=\"dropdown\">
            <div class=\"dropdown-toggle ";
        // line 25
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 25) == "customer")) {
            yield "user-avatar-customer";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 25) == "driver")) {
            yield "user-avatar-driver";
        } else {
            yield "user-avatar-dispatcher";
        }
        yield "\" id=\"userMenuToggle\" aria-haspopup=\"true\" aria-expanded=\"false\">
                ";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('initials')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "name", [], "any", false, false, false, 26)), "html", null, true);
        yield "
            </div>

            <div class=\"dropdown-menu\" id=\"userMenuDropdown\" role=\"menu\">
                <div class=\"dropdown-header\">
                    <p class=\"font-semibold text-gray-800 m-0 mb-1\">";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "name", [], "any", false, false, false, 31), "html", null, true);
        yield "</p>
                    <p class=\"text-xs text-gray-600 m-0\">";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "email", [], "any", false, false, false, 32), "html", null, true);
        yield "</p>
                    <span class=\"inline-block mt-2 px-2 py-1 text-xs font-semibold rounded bg-";
        // line 33
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 33) == "customer")) ? ("primary") : ((((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 33) == "driver")) ? ("success") : ("warning"))));
        yield "-100 text-";
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 33) == "customer")) ? ("primary") : ((((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 33) == "driver")) ? ("success") : ("warning"))));
        yield "-700\">
                        ";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 34)), "html", null, true);
        yield "
                    </span>
                </div>

                <div class=\"dropdown-divider\"></div>

                <a href=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\" class=\"dropdown-item\">Profile</a>

                <div class=\"dropdown-divider\"></div>

                <a href=\"";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("logout"), "html", null, true);
        yield "\" class=\"dropdown-item-danger\">Log Out</a>
            </div>
        </li>
    </ul>
</nav>

";
        // line 51
        yield "<button class=\"mobile-menu-toggle\" id=\"mobileMenuToggle\" aria-label=\"Open menu\">
    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"></path>
    </svg>
</button>

";
        // line 58
        yield "<div class=\"mobile-menu-overlay\" id=\"mobileMenuOverlay\"></div>

";
        // line 61
        yield "<div class=\"mobile-menu\" id=\"mobileMenu\">
    <div class=\"mobile-menu-header\">
        <div>
            <p class=\"font-semibold text-gray-800 m-0\">";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "name", [], "any", false, false, false, 64), "html", null, true);
        yield "</p>
            <p class=\"text-xs text-gray-600 m-0 mt-1\">";
        // line 65
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "email", [], "any", false, false, false, 65), "html", null, true);
        yield "</p>
            <span class=\"inline-block mt-2 px-2 py-1 text-xs font-semibold rounded bg-";
        // line 66
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 66) == "customer")) ? ("primary") : ((((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 66) == "driver")) ? ("success") : ("warning"))));
        yield "-100 text-";
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 66) == "customer")) ? ("primary") : ((((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 66) == "driver")) ? ("success") : ("warning"))));
        yield "-700\">
                ";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 67)), "html", null, true);
        yield "
            </span>
        </div>
        <button class=\"mobile-menu-close\" id=\"mobileMenuClose\" aria-label=\"Close menu\">
            <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
            </svg>
        </button>
    </div>

    <nav class=\"mobile-menu-nav\">
        <a href=\"";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dashboard"), "html", null, true);
        yield "\" class=\"mobile-menu-item\">Dashboard</a>

        ";
        // line 80
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 80) == "customer")) {
            // line 81
            yield "            <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">My Orders</a>
            <a href=\"";
            // line 82
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("addresses"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">My Addresses</a>
        ";
        }
        // line 84
        yield "
        ";
        // line 85
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 85) == "driver")) {
            // line 86
            yield "            <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("deliveries"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">My Deliveries</a>
            <a href=\"";
            // line 87
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("availability"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">Availability</a>
        ";
        }
        // line 89
        yield "
        ";
        // line 90
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["current_user"] ?? null), "role", [], "any", false, false, false, 90) == "dispatcher")) {
            // line 91
            yield "            <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders/pending"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">Pending Orders</a>
            <a href=\"";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">All Orders</a>
            <a href=\"";
            // line 93
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">Drivers</a>
            <a href=\"";
            // line 94
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/customers"), "html", null, true);
            yield "\" class=\"mobile-menu-item\">Customers</a>
        ";
        }
        // line 96
        yield "
        <div class=\"border-t border-gray-200 my-4\"></div>

        <a href=\"";
        // line 99
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\" class=\"mobile-menu-item\">Profile</a>

        <div class=\"border-t border-gray-200 my-4\"></div>

        <a href=\"";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("logout"), "html", null, true);
        yield "\" class=\"mobile-menu-item text-danger-600\">Log Out</a>
    </nav>
</div>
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
        return array (  276 => 103,  269 => 99,  264 => 96,  259 => 94,  255 => 93,  251 => 92,  246 => 91,  244 => 90,  241 => 89,  236 => 87,  231 => 86,  229 => 85,  226 => 84,  221 => 82,  216 => 81,  214 => 80,  209 => 78,  195 => 67,  189 => 66,  185 => 65,  181 => 64,  176 => 61,  172 => 58,  164 => 51,  155 => 44,  148 => 40,  139 => 34,  133 => 33,  129 => 32,  125 => 31,  117 => 26,  107 => 25,  104 => 24,  101 => 22,  96 => 20,  92 => 19,  88 => 18,  83 => 17,  81 => 16,  78 => 15,  73 => 13,  68 => 12,  66 => 11,  63 => 10,  58 => 8,  53 => 7,  51 => 6,  46 => 4,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Desktop Navigation #}
<nav class=\"hidden md:flex items-center gap-6\">
    <ul class=\"flex items-center gap-6 m-0 p-0 list-none\">
        <li><a href=\"{{ url('dashboard') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Dashboard</a></li>

        {% if current_user.role == 'customer' %}
            <li><a href=\"{{ url('orders') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">My Orders</a></li>
            <li><a href=\"{{ url('addresses') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">My Addresses</a></li>
        {% endif %}

        {% if current_user.role == 'driver' %}
            <li><a href=\"{{ url('deliveries') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">My Deliveries</a></li>
            <li><a href=\"{{ url('availability') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Availability</a></li>
        {% endif %}

        {% if current_user.role == 'dispatcher' %}
            <li><a href=\"{{ url('dispatcher/orders/pending') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Pending Orders</a></li>
            <li><a href=\"{{ url('dispatcher/orders') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">All Orders</a></li>
            <li><a href=\"{{ url('dispatcher/drivers') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Drivers</a></li>
            <li><a href=\"{{ url('dispatcher/customers') }}\" class=\"text-gray-700 hover:text-primary-600 no-underline font-medium transition-colors\">Customers</a></li>
        {% endif %}

        {# User Avatar Dropdown #}
        <li class=\"dropdown\">
            <div class=\"dropdown-toggle {% if current_user.role == 'customer' %}user-avatar-customer{% elseif current_user.role == 'driver' %}user-avatar-driver{% else %}user-avatar-dispatcher{% endif %}\" id=\"userMenuToggle\" aria-haspopup=\"true\" aria-expanded=\"false\">
                {{ current_user.name|initials }}
            </div>

            <div class=\"dropdown-menu\" id=\"userMenuDropdown\" role=\"menu\">
                <div class=\"dropdown-header\">
                    <p class=\"font-semibold text-gray-800 m-0 mb-1\">{{ current_user.name }}</p>
                    <p class=\"text-xs text-gray-600 m-0\">{{ current_user.email }}</p>
                    <span class=\"inline-block mt-2 px-2 py-1 text-xs font-semibold rounded bg-{{ current_user.role == 'customer' ? 'primary' : (current_user.role == 'driver' ? 'success' : 'warning') }}-100 text-{{ current_user.role == 'customer' ? 'primary' : (current_user.role == 'driver' ? 'success' : 'warning') }}-700\">
                        {{ current_user.role|capitalize }}
                    </span>
                </div>

                <div class=\"dropdown-divider\"></div>

                <a href=\"{{ url('profile') }}\" class=\"dropdown-item\">Profile</a>

                <div class=\"dropdown-divider\"></div>

                <a href=\"{{ url('logout') }}\" class=\"dropdown-item-danger\">Log Out</a>
            </div>
        </li>
    </ul>
</nav>

{# Mobile Menu Toggle #}
<button class=\"mobile-menu-toggle\" id=\"mobileMenuToggle\" aria-label=\"Open menu\">
    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"></path>
    </svg>
</button>

{# Mobile Menu Overlay #}
<div class=\"mobile-menu-overlay\" id=\"mobileMenuOverlay\"></div>

{# Mobile Slide-out Menu #}
<div class=\"mobile-menu\" id=\"mobileMenu\">
    <div class=\"mobile-menu-header\">
        <div>
            <p class=\"font-semibold text-gray-800 m-0\">{{ current_user.name }}</p>
            <p class=\"text-xs text-gray-600 m-0 mt-1\">{{ current_user.email }}</p>
            <span class=\"inline-block mt-2 px-2 py-1 text-xs font-semibold rounded bg-{{ current_user.role == 'customer' ? 'primary' : (current_user.role == 'driver' ? 'success' : 'warning') }}-100 text-{{ current_user.role == 'customer' ? 'primary' : (current_user.role == 'driver' ? 'success' : 'warning') }}-700\">
                {{ current_user.role|capitalize }}
            </span>
        </div>
        <button class=\"mobile-menu-close\" id=\"mobileMenuClose\" aria-label=\"Close menu\">
            <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
            </svg>
        </button>
    </div>

    <nav class=\"mobile-menu-nav\">
        <a href=\"{{ url('dashboard') }}\" class=\"mobile-menu-item\">Dashboard</a>

        {% if current_user.role == 'customer' %}
            <a href=\"{{ url('orders') }}\" class=\"mobile-menu-item\">My Orders</a>
            <a href=\"{{ url('addresses') }}\" class=\"mobile-menu-item\">My Addresses</a>
        {% endif %}

        {% if current_user.role == 'driver' %}
            <a href=\"{{ url('deliveries') }}\" class=\"mobile-menu-item\">My Deliveries</a>
            <a href=\"{{ url('availability') }}\" class=\"mobile-menu-item\">Availability</a>
        {% endif %}

        {% if current_user.role == 'dispatcher' %}
            <a href=\"{{ url('dispatcher/orders/pending') }}\" class=\"mobile-menu-item\">Pending Orders</a>
            <a href=\"{{ url('dispatcher/orders') }}\" class=\"mobile-menu-item\">All Orders</a>
            <a href=\"{{ url('dispatcher/drivers') }}\" class=\"mobile-menu-item\">Drivers</a>
            <a href=\"{{ url('dispatcher/customers') }}\" class=\"mobile-menu-item\">Customers</a>
        {% endif %}

        <div class=\"border-t border-gray-200 my-4\"></div>

        <a href=\"{{ url('profile') }}\" class=\"mobile-menu-item\">Profile</a>

        <div class=\"border-t border-gray-200 my-4\"></div>

        <a href=\"{{ url('logout') }}\" class=\"mobile-menu-item text-danger-600\">Log Out</a>
    </nav>
</div>
", "partials/nav.twig", "C:\\wamp64\\www\\dms\\src\\Views\\partials\\nav.twig");
    }
}
