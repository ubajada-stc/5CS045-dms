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
            'stylesheets' => [$this, 'block_stylesheets'],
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
<div class=\"stats-grid\">
    <div class=\"stat-card pending\">
        <div class=\"stat-icon\">⏳</div>
        <div class=\"stat-content\">
            <h3>";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["pendingCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Pending Orders</p>
        </div>
    </div>

    <div class=\"stat-card active\">
        <div class=\"stat-icon\">🚚</div>
        <div class=\"stat-content\">
            <h3>";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["activeCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Active Deliveries</p>
        </div>
    </div>

    <div class=\"stat-card completed\">
        <div class=\"stat-icon\">✓</div>
        <div class=\"stat-content\">
            <h3>";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["completedCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Completed Orders</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class=\"card\">
    <h2>Quick Actions</h2>
    <div class=\"quick-actions\">
        <a href=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders/create"), "html", null, true);
        yield "\" class=\"action-button primary\">
            <div class=\"action-icon\">📦</div>
            <div class=\"action-content\">
                <strong>Create New Order</strong>
                <span>Start a new delivery request</span>
            </div>
        </a>

        <a href=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("addresses"), "html", null, true);
        yield "\" class=\"action-button secondary\">
            <div class=\"action-icon\">📍</div>
            <div class=\"action-content\">
                <strong>Manage Addresses</strong>
                <span>View and edit your saved addresses</span>
            </div>
        </a>

        <a href=\"";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders"), "html", null, true);
        yield "\" class=\"action-button secondary\">
            <div class=\"action-icon\">📋</div>
            <div class=\"action-content\">
                <strong>View All Orders</strong>
                <span>See your complete order history</span>
            </div>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Recent Orders</h2>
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
            yield "        <div class=\"empty-state\">
            <div class=\"empty-icon\">📦</div>
            <h3>No orders yet</h3>
            <p>You haven't placed any orders. Create your first order to get started!</p>
            <a href=\"";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("orders/create"), "html", null, true);
            yield "\" class=\"btn btn-primary mt-2\">Create New Order</a>
        </div>
    ";
        } else {
            // line 84
            yield "        <table class=\"orders-table\">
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
            // line 96
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentOrders"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 97
                yield "                    <tr>
                        <td><strong>";
                // line 98
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 98));
                yield "</strong></td>
                        <td>
                            ";
                // line 100
                $context["statusClass"] = "badge-secondary";
                // line 101
                yield "                            ";
                $context["statusLabel"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 101));
                // line 102
                yield "
                            ";
                // line 103
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 103) == "pending")) {
                    // line 104
                    yield "                                ";
                    $context["statusClass"] = "badge-warning";
                    // line 105
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 105) == "assigned")) {
                    // line 106
                    yield "                                ";
                    $context["statusClass"] = "badge-info";
                    // line 107
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 107) == "picked_up")) {
                    // line 108
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 109
                    yield "                                ";
                    $context["statusLabel"] = "Picked Up";
                    // line 110
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 110) == "in_transit")) {
                    // line 111
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 112
                    yield "                                ";
                    $context["statusLabel"] = "In Transit";
                    // line 113
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 113) == "delivered")) {
                    // line 114
                    yield "                                ";
                    $context["statusClass"] = "badge-success";
                    // line 115
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 115) == "cancelled")) {
                    // line 116
                    yield "                                ";
                    $context["statusClass"] = "badge-danger";
                    // line 117
                    yield "                            ";
                }
                // line 118
                yield "
                            <span class=\"badge ";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                ";
                // line 120
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusLabel"] ?? null), "html", null, true);
                yield "
                            </span>
                        </td>
                        <td>
                            <div class=\"address-preview\">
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
                yield "                            </div>
                        </td>
                        <td>
                            <div class=\"address-preview\">
                                ";
                // line 131
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 131), 0, 30));
                yield "
                                ";
                // line 132
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 132)) > 30)) {
                    yield "...";
                }
                // line 133
                yield "                            </div>
                        </td>
                        <td>
                            ";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getCreatedAt", [], "method", false, false, false, 136), "M d, g:i A"), "html", null, true);
                yield "
                        </td>
                        <td>
                            <a href=\"";
                // line 139
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 139))), "html", null, true);
                yield "\" class=\"btn btn-sm btn-primary\">View</a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 143
            yield "            </tbody>
        </table>
    ";
        }
        // line 146
        yield "</div>
";
        yield from [];
    }

    // line 149
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 150
        yield "<style>
.page-header {
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
}

.stat-card.pending .stat-icon {
    background: #fff3cd;
}

.stat-card.active .stat-icon {
    background: #cfe2ff;
}

.stat-card.completed .stat-icon {
    background: #d4edda;
}

.stat-content h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 20px;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.card-header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card-header-section h2 {
    margin: 0;
    border-bottom: none;
    padding-bottom: 0;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 15px;
}

.action-button {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s;
    border: 2px solid transparent;
}

.action-button.primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
}

.action-button.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.action-button.secondary {
    background: #f8f9fa;
    border-color: #dee2e6;
    color: #333;
}

.action-button.secondary:hover {
    background: #e9ecef;
    border-color: #007bff;
}

.action-icon {
    font-size: 32px;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.action-content {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.action-content strong {
    font-size: 16px;
}

.action-button.primary .action-content strong {
    color: white;
}

.action-content span {
    font-size: 13px;
    opacity: 0.8;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 22px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 20px;
    font-size: 15px;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    text-align: left;
    font-weight: 600;
    padding: 12px;
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-size: 14px;
}

.orders-table td {
    padding: 12px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.address-preview {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-danger {
    background-color: #dc3545;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.btn {
    display: inline-block;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

.mt-2 {
    margin-top: 20px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-preview {
        max-width: 120px;
    }
}
</style>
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
        return array (  337 => 150,  330 => 149,  324 => 146,  319 => 143,  309 => 139,  303 => 136,  298 => 133,  294 => 132,  290 => 131,  284 => 127,  280 => 126,  276 => 125,  268 => 120,  264 => 119,  261 => 118,  258 => 117,  255 => 116,  252 => 115,  249 => 114,  246 => 113,  243 => 112,  240 => 111,  237 => 110,  234 => 109,  231 => 108,  228 => 107,  225 => 106,  222 => 105,  219 => 104,  217 => 103,  214 => 102,  211 => 101,  209 => 100,  204 => 98,  201 => 97,  197 => 96,  183 => 84,  177 => 81,  171 => 77,  169 => 76,  165 => 74,  159 => 72,  157 => 71,  140 => 57,  129 => 49,  118 => 41,  105 => 31,  94 => 23,  83 => 15,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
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
<div class=\"stats-grid\">
    <div class=\"stat-card pending\">
        <div class=\"stat-icon\">⏳</div>
        <div class=\"stat-content\">
            <h3>{{ pendingCount }}</h3>
            <p>Pending Orders</p>
        </div>
    </div>

    <div class=\"stat-card active\">
        <div class=\"stat-icon\">🚚</div>
        <div class=\"stat-content\">
            <h3>{{ activeCount }}</h3>
            <p>Active Deliveries</p>
        </div>
    </div>

    <div class=\"stat-card completed\">
        <div class=\"stat-icon\">✓</div>
        <div class=\"stat-content\">
            <h3>{{ completedCount }}</h3>
            <p>Completed Orders</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class=\"card\">
    <h2>Quick Actions</h2>
    <div class=\"quick-actions\">
        <a href=\"{{ url('orders/create') }}\" class=\"action-button primary\">
            <div class=\"action-icon\">📦</div>
            <div class=\"action-content\">
                <strong>Create New Order</strong>
                <span>Start a new delivery request</span>
            </div>
        </a>

        <a href=\"{{ url('addresses') }}\" class=\"action-button secondary\">
            <div class=\"action-icon\">📍</div>
            <div class=\"action-content\">
                <strong>Manage Addresses</strong>
                <span>View and edit your saved addresses</span>
            </div>
        </a>

        <a href=\"{{ url('orders') }}\" class=\"action-button secondary\">
            <div class=\"action-icon\">📋</div>
            <div class=\"action-content\">
                <strong>View All Orders</strong>
                <span>See your complete order history</span>
            </div>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Recent Orders</h2>
        {% if recentOrders is not empty %}
            <a href=\"{{ url('orders') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
        {% endif %}
    </div>

    {% if recentOrders is empty %}
        <div class=\"empty-state\">
            <div class=\"empty-icon\">📦</div>
            <h3>No orders yet</h3>
            <p>You haven't placed any orders. Create your first order to get started!</p>
            <a href=\"{{ url('orders/create') }}\" class=\"btn btn-primary mt-2\">Create New Order</a>
        </div>
    {% else %}
        <table class=\"orders-table\">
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
                        <td>
                            <div class=\"address-preview\">
                                {{ order.getPickupAddress()|slice(0, 30)|e }}
                                {% if order.getPickupAddress()|length > 30 %}...{% endif %}
                            </div>
                        </td>
                        <td>
                            <div class=\"address-preview\">
                                {{ order.getDeliveryAddress()|slice(0, 30)|e }}
                                {% if order.getDeliveryAddress()|length > 30 %}...{% endif %}
                            </div>
                        </td>
                        <td>
                            {{ order.getCreatedAt()|format_datetime('M d, g:i A') }}
                        </td>
                        <td>
                            <a href=\"{{ url('orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-sm btn-primary\">View</a>
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    {% endif %}
</div>
{% endblock %}

{% block stylesheets %}
<style>
.page-header {
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
}

.stat-card.pending .stat-icon {
    background: #fff3cd;
}

.stat-card.active .stat-icon {
    background: #cfe2ff;
}

.stat-card.completed .stat-icon {
    background: #d4edda;
}

.stat-content h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 20px;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.card-header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card-header-section h2 {
    margin: 0;
    border-bottom: none;
    padding-bottom: 0;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 15px;
}

.action-button {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s;
    border: 2px solid transparent;
}

.action-button.primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
}

.action-button.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.action-button.secondary {
    background: #f8f9fa;
    border-color: #dee2e6;
    color: #333;
}

.action-button.secondary:hover {
    background: #e9ecef;
    border-color: #007bff;
}

.action-icon {
    font-size: 32px;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.action-content {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.action-content strong {
    font-size: 16px;
}

.action-button.primary .action-content strong {
    color: white;
}

.action-content span {
    font-size: 13px;
    opacity: 0.8;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 22px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 20px;
    font-size: 15px;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    text-align: left;
    font-weight: 600;
    padding: 12px;
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-size: 14px;
}

.orders-table td {
    padding: 12px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.address-preview {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-danger {
    background-color: #dc3545;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.btn {
    display: inline-block;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

.mt-2 {
    margin-top: 20px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-preview {
        max-width: 120px;
    }
}
</style>
{% endblock %}
", "customer/dashboard.twig", "C:\\wamp64\\www\\dms\\src\\Views\\customer\\dashboard.twig");
    }
}
