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

/* customer/dashboard.twig */
class __TwigTemplate_d9b7f46b2c2e904103e076280fd6fe8e extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "layouts/base.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layouts/base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Customer Dashboard - ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["app_name"] ?? null), "html", null, true);
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "<div class=\"page-header\">
    <h1>Customer Dashboard</h1>
</div>

<!-- Statistics Grid -->
<div class=\"grid grid-cols-1 md:grid-cols-3 gap-5 mb-8\">
    <div class=\"bg-white rounded-lg p-6 flex items-center gap-5 shadow-sm border-l-4 border-warning-500\">
        <div class=\"w-15 h-15 rounded-full bg-warning-100 flex items-center justify-center text-3xl flex-shrink-0\">⏳</div>
        <div>
            <h3 class=\"text-3xl font-bold text-gray-800 mb-1\">";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["pendingCount"] ?? null), "html", null, true);
        yield "</h3>
            <p class=\"text-gray-600 text-sm m-0\">Pending Orders</p>
        </div>
    </div>

    <div class=\"bg-white rounded-lg p-6 flex items-center gap-5 shadow-sm border-l-4 border-primary-500\">
        <div class=\"w-15 h-15 rounded-full bg-primary-100 flex items-center justify-center text-3xl flex-shrink-0\">🚚</div>
        <div>
            <h3 class=\"text-3xl font-bold text-gray-800 mb-1\">";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["activeCount"] ?? null), "html", null, true);
        yield "</h3>
            <p class=\"text-gray-600 text-sm m-0\">Active Deliveries</p>
        </div>
    </div>

    <div class=\"bg-white rounded-lg p-6 flex items-center gap-5 shadow-sm border-l-4 border-success-500\">
        <div class=\"w-15 h-15 rounded-full bg-success-100 flex items-center justify-center text-3xl flex-shrink-0\">✓</div>
        <div>
            <h3 class=\"text-3xl font-bold text-gray-800 mb-1\">";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["completedCount"] ?? null), "html", null, true);
        yield "</h3>
            <p class=\"text-gray-600 text-sm m-0\">Completed Orders</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class=\"card mb-5\">
    <h2 class=\"text-xl font-semibold text-gray-800 m-0 mb-5 pb-2.5 border-b-2 border-primary-500\">Quick Actions</h2>
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
        <a href=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders/create"), "html", null, true);
        yield "\" class=\"flex items-center gap-4 p-5 rounded-lg no-underline transition-all hover:-translate-y-0.5 hover:shadow-lg bg-gradient-to-br from-primary-500 to-primary-600 text-white\">
            <div class=\"text-3xl w-12 h-12 flex items-center justify-center flex-shrink-0\">📦</div>
            <div class=\"flex flex-col gap-1\">
                <strong class=\"text-base text-white\">Create New Order</strong>
                <span class=\"text-sm opacity-90\">Start a new delivery request</span>
            </div>
        </a>

        <a href=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("addresses"), "html", null, true);
        yield "\" class=\"flex items-center gap-4 p-5 rounded-lg no-underline transition-all hover:bg-gray-100 hover:border-primary-500 bg-gray-50 border-2 border-gray-200 text-gray-800\">
            <div class=\"text-3xl w-12 h-12 flex items-center justify-center flex-shrink-0\">📍</div>
            <div class=\"flex flex-col gap-1\">
                <strong class=\"text-base\">Manage Addresses</strong>
                <span class=\"text-sm opacity-80\">View and edit your saved addresses</span>
            </div>
        </a>

        <a href=\"";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders"), "html", null, true);
        yield "\" class=\"flex items-center gap-4 p-5 rounded-lg no-underline transition-all hover:bg-gray-100 hover:border-primary-500 bg-gray-50 border-2 border-gray-200 text-gray-800\">
            <div class=\"text-3xl w-12 h-12 flex items-center justify-center flex-shrink-0\">📋</div>
            <div class=\"flex flex-col gap-1\">
                <strong class=\"text-base\">View All Orders</strong>
                <span class=\"text-sm opacity-80\">See your complete order history</span>
            </div>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-5\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0 pb-2.5 border-b-2 border-primary-500\">Recent Orders</h2>
        ";
        // line 71
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["recentOrders"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 72
            yield "            <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders"), "html", null, true);
            yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
        ";
        }
        // line 74
        yield "    </div>

    ";
        // line 76
        if (Twig\Extension\CoreExtension::testEmpty(($context["recentOrders"] ?? null))) {
            // line 77
            yield "        <div class=\"text-center py-16\">
            <div class=\"text-6xl mb-5 opacity-50\">📦</div>
            <h3 class=\"text-2xl m-0 mb-2.5 text-gray-800\">No orders yet</h3>
            <p class=\"text-gray-600 mb-5 text-base\">You haven't placed any orders. Create your first order to get started!</p>
            <a href=\"";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders/create"), "html", null, true);
            yield "\" class=\"btn btn-primary mt-5\">Create New Order</a>
        </div>
    ";
        } else {
            // line 84
            yield "        <div class=\"overflow-x-auto\">
        <table class=\"table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Status</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 97
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentOrders"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 98
                yield "                    <tr>
                        <td><strong>";
                // line 99
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 99));
                yield "</strong></td>
                        <td>
                            ";
                // line 101
                $context["statusClass"] = "badge-secondary";
                // line 102
                yield "                            ";
                $context["statusLabel"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 102));
                // line 103
                yield "
                            ";
                // line 104
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 104) == "pending")) {
                    // line 105
                    yield "                                ";
                    $context["statusClass"] = "badge-warning";
                    // line 106
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 106) == "assigned")) {
                    // line 107
                    yield "                                ";
                    $context["statusClass"] = "badge-info";
                    // line 108
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 108) == "picked_up")) {
                    // line 109
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 110
                    yield "                                ";
                    $context["statusLabel"] = "Picked Up";
                    // line 111
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 111) == "in_transit")) {
                    // line 112
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 113
                    yield "                                ";
                    $context["statusLabel"] = "In Transit";
                    // line 114
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 114) == "delivered")) {
                    // line 115
                    yield "                                ";
                    $context["statusClass"] = "badge-success";
                    // line 116
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 116) == "cancelled")) {
                    // line 117
                    yield "                                ";
                    $context["statusClass"] = "badge-danger";
                    // line 118
                    yield "                            ";
                }
                // line 119
                yield "
                            <span class=\"badge ";
                // line 120
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                ";
                // line 121
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusLabel"] ?? null), "html", null, true);
                yield "
                            </span>
                        </td>
                        <td class=\"text-sm\">
                            ";
                // line 125
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 125), 0, 30));
                yield "
                            ";
                // line 126
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 126)) > 30)) {
                    yield "...";
                }
                // line 127
                yield "                        </td>
                        <td class=\"text-sm\">
                            ";
                // line 129
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 129), 0, 30));
                yield "
                            ";
                // line 130
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 130)) > 30)) {
                    yield "...";
                }
                // line 131
                yield "                        </td>
                        <td class=\"text-sm\">
                            ";
                // line 133
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getCreatedAt", [], "method", false, false, false, 133), "M d, g:i A"), "html", null, true);
                yield "
                        </td>
                        <td>
                            <a href=\"";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 136))), "html", null, true);
                yield "\" class=\"btn btn-sm btn-primary\">View</a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 140
            yield "            </tbody>
        </table>
        </div>
    ";
        }
        // line 144
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "customer/dashboard.twig";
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
        return array (  321 => 144,  315 => 140,  305 => 136,  299 => 133,  295 => 131,  291 => 130,  287 => 129,  283 => 127,  279 => 126,  275 => 125,  268 => 121,  264 => 120,  261 => 119,  258 => 118,  255 => 117,  252 => 116,  249 => 115,  246 => 114,  243 => 113,  240 => 112,  237 => 111,  234 => 110,  231 => 109,  228 => 108,  225 => 107,  222 => 106,  219 => 105,  217 => 104,  214 => 103,  211 => 102,  209 => 101,  204 => 99,  201 => 98,  197 => 97,  182 => 84,  176 => 81,  170 => 77,  168 => 76,  164 => 74,  158 => 72,  156 => 71,  139 => 57,  128 => 49,  117 => 41,  104 => 31,  93 => 23,  82 => 15,  71 => 6,  64 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Customer Dashboard - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Customer Dashboard</h1>
</div>

<!-- Statistics Grid -->
<div class=\"grid grid-cols-1 md:grid-cols-3 gap-5 mb-8\">
    <div class=\"bg-white rounded-lg p-6 flex items-center gap-5 shadow-sm border-l-4 border-warning-500\">
        <div class=\"w-15 h-15 rounded-full bg-warning-100 flex items-center justify-center text-3xl flex-shrink-0\">⏳</div>
        <div>
            <h3 class=\"text-3xl font-bold text-gray-800 mb-1\">{{ pendingCount }}</h3>
            <p class=\"text-gray-600 text-sm m-0\">Pending Orders</p>
        </div>
    </div>

    <div class=\"bg-white rounded-lg p-6 flex items-center gap-5 shadow-sm border-l-4 border-primary-500\">
        <div class=\"w-15 h-15 rounded-full bg-primary-100 flex items-center justify-center text-3xl flex-shrink-0\">🚚</div>
        <div>
            <h3 class=\"text-3xl font-bold text-gray-800 mb-1\">{{ activeCount }}</h3>
            <p class=\"text-gray-600 text-sm m-0\">Active Deliveries</p>
        </div>
    </div>

    <div class=\"bg-white rounded-lg p-6 flex items-center gap-5 shadow-sm border-l-4 border-success-500\">
        <div class=\"w-15 h-15 rounded-full bg-success-100 flex items-center justify-center text-3xl flex-shrink-0\">✓</div>
        <div>
            <h3 class=\"text-3xl font-bold text-gray-800 mb-1\">{{ completedCount }}</h3>
            <p class=\"text-gray-600 text-sm m-0\">Completed Orders</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class=\"card mb-5\">
    <h2 class=\"text-xl font-semibold text-gray-800 m-0 mb-5 pb-2.5 border-b-2 border-primary-500\">Quick Actions</h2>
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
        <a href=\"{{ url('orders/create') }}\" class=\"flex items-center gap-4 p-5 rounded-lg no-underline transition-all hover:-translate-y-0.5 hover:shadow-lg bg-gradient-to-br from-primary-500 to-primary-600 text-white\">
            <div class=\"text-3xl w-12 h-12 flex items-center justify-center flex-shrink-0\">📦</div>
            <div class=\"flex flex-col gap-1\">
                <strong class=\"text-base text-white\">Create New Order</strong>
                <span class=\"text-sm opacity-90\">Start a new delivery request</span>
            </div>
        </a>

        <a href=\"{{ url('addresses') }}\" class=\"flex items-center gap-4 p-5 rounded-lg no-underline transition-all hover:bg-gray-100 hover:border-primary-500 bg-gray-50 border-2 border-gray-200 text-gray-800\">
            <div class=\"text-3xl w-12 h-12 flex items-center justify-center flex-shrink-0\">📍</div>
            <div class=\"flex flex-col gap-1\">
                <strong class=\"text-base\">Manage Addresses</strong>
                <span class=\"text-sm opacity-80\">View and edit your saved addresses</span>
            </div>
        </a>

        <a href=\"{{ url('orders') }}\" class=\"flex items-center gap-4 p-5 rounded-lg no-underline transition-all hover:bg-gray-100 hover:border-primary-500 bg-gray-50 border-2 border-gray-200 text-gray-800\">
            <div class=\"text-3xl w-12 h-12 flex items-center justify-center flex-shrink-0\">📋</div>
            <div class=\"flex flex-col gap-1\">
                <strong class=\"text-base\">View All Orders</strong>
                <span class=\"text-sm opacity-80\">See your complete order history</span>
            </div>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-5\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0 pb-2.5 border-b-2 border-primary-500\">Recent Orders</h2>
        {% if recentOrders is not empty %}
            <a href=\"{{ url('orders') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
        {% endif %}
    </div>

    {% if recentOrders is empty %}
        <div class=\"text-center py-16\">
            <div class=\"text-6xl mb-5 opacity-50\">📦</div>
            <h3 class=\"text-2xl m-0 mb-2.5 text-gray-800\">No orders yet</h3>
            <p class=\"text-gray-600 mb-5 text-base\">You haven't placed any orders. Create your first order to get started!</p>
            <a href=\"{{ url('orders/create') }}\" class=\"btn btn-primary mt-5\">Create New Order</a>
        </div>
    {% else %}
        <div class=\"overflow-x-auto\">
        <table class=\"table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Status</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {% for order in recentOrders %}
                    <tr>
                        <td><strong>{{ order.getOrderNumber()|e }}</strong></td>
                        <td>
                            {% set statusClass = 'badge-secondary' %}
                            {% set statusLabel = order.getStatus()|capitalize %}

                            {% if order.getStatus() == 'pending' %}
                                {% set statusClass = 'badge-warning' %}
                            {% elseif order.getStatus() == 'assigned' %}
                                {% set statusClass = 'badge-info' %}
                            {% elseif order.getStatus() == 'picked_up' %}
                                {% set statusClass = 'badge-primary' %}
                                {% set statusLabel = 'Picked Up' %}
                            {% elseif order.getStatus() == 'in_transit' %}
                                {% set statusClass = 'badge-primary' %}
                                {% set statusLabel = 'In Transit' %}
                            {% elseif order.getStatus() == 'delivered' %}
                                {% set statusClass = 'badge-success' %}
                            {% elseif order.getStatus() == 'cancelled' %}
                                {% set statusClass = 'badge-danger' %}
                            {% endif %}

                            <span class=\"badge {{ statusClass }}\">
                                {{ statusLabel }}
                            </span>
                        </td>
                        <td class=\"text-sm\">
                            {{ order.getPickupAddress()|slice(0, 30)|e }}
                            {% if order.getPickupAddress()|length > 30 %}...{% endif %}
                        </td>
                        <td class=\"text-sm\">
                            {{ order.getDeliveryAddress()|slice(0, 30)|e }}
                            {% if order.getDeliveryAddress()|length > 30 %}...{% endif %}
                        </td>
                        <td class=\"text-sm\">
                            {{ order.getCreatedAt()|format_datetime('M d, g:i A') }}
                        </td>
                        <td>
                            <a href=\"{{ url('orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-sm btn-primary\">View</a>
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
        </div>
    {% endif %}
</div>
{% endblock %}
", "customer/dashboard.twig", "C:\\wamp64\\www\\dms\\src\\Views\\customer\\dashboard.twig");
    }
}
