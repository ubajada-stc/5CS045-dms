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

/* dispatcher/orders/list.twig */
class __TwigTemplate_63aa72cff217a26ecabf50c1c81cc452 extends Template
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
        yield "All Orders - ";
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
    <h1>All Orders</h1>
    <div class=\"header-actions\">
        <a href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dashboard"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Back to Dashboard</a>
    </div>
</div>

";
        // line 13
        if (Twig\Extension\CoreExtension::testEmpty(($context["orders"] ?? null))) {
            // line 14
            yield "    <div class=\"card text-center\">
        <div class=\"empty-state\">
            <h2>No orders found</h2>
            <p>There are no orders in the system yet.</p>
        </div>
    </div>
";
        } else {
            // line 21
            yield "    <div class=\"card\">
        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 36
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["orders"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 37
                yield "                    <tr>
                        <td><strong>";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 38));
                yield "</strong></td>
                        <td>";
                // line 39
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", true, true, false, 39) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 39)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 39), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unknown")));
                yield "</td>
                        <td>
                            ";
                // line 41
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", false, false, false, 41)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 42
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", false, false, false, 42));
                    yield "
                            ";
                } else {
                    // line 44
                    yield "                                <span class=\"text-muted\">Unassigned</span>
                            ";
                }
                // line 46
                yield "                        </td>
                        <td>
                            ";
                // line 48
                $context["statusClass"] = "badge-secondary";
                // line 49
                yield "                            ";
                $context["statusLabel"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 49));
                // line 50
                yield "
                            ";
                // line 51
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 51) == "pending")) {
                    // line 52
                    yield "                                ";
                    $context["statusClass"] = "badge-warning";
                    // line 53
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 53) == "assigned")) {
                    // line 54
                    yield "                                ";
                    $context["statusClass"] = "badge-info";
                    // line 55
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 55) == "picked_up")) {
                    // line 56
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 57
                    yield "                                ";
                    $context["statusLabel"] = "Picked Up";
                    // line 58
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 58) == "in_transit")) {
                    // line 59
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 60
                    yield "                                ";
                    $context["statusLabel"] = "In Transit";
                    // line 61
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 61) == "delivered")) {
                    // line 62
                    yield "                                ";
                    $context["statusClass"] = "badge-success";
                    // line 63
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 63) == "cancelled")) {
                    // line 64
                    yield "                                ";
                    $context["statusClass"] = "badge-danger";
                    // line 65
                    yield "                            ";
                }
                // line 66
                yield "
                            <span class=\"badge ";
                // line 67
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                ";
                // line 68
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusLabel"] ?? null), "html", null, true);
                yield "
                            </span>
                        </td>
                        <td>
                            <div class=\"address-preview\">
                                ";
                // line 73
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 73), 0, 35));
                yield "
                                ";
                // line 74
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 74)) > 35)) {
                    yield "...";
                }
                // line 75
                yield "                            </div>
                        </td>
                        <td>
                            <div class=\"address-preview\">
                                ";
                // line 79
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 79), 0, 35));
                yield "
                                ";
                // line 80
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 80)) > 35)) {
                    yield "...";
                }
                // line 81
                yield "                            </div>
                        </td>
                        <td>
                            ";
                // line 84
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getCreatedAt", [], "method", false, false, false, 84), "M d, Y g:i A"), "html", null, true);
                yield "
                        </td>
                        <td>
                            <a href=\"";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 87))), "html", null, true);
                yield "\" class=\"btn btn-secondary btn-sm\">View</a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 91
            yield "            </tbody>
        </table>
    </div>
";
        }
        yield from [];
    }

    // line 97
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 98
        yield "<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
}

.empty-state h2 {
    color: #6c757d;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6c757d;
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
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.text-muted {
    color: #6c757d;
    font-style: italic;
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

@media (max-width: 1024px) {
    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-preview {
        max-width: 150px;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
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
        return "dispatcher/orders/list.twig";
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
        return array (  270 => 98,  263 => 97,  254 => 91,  244 => 87,  238 => 84,  233 => 81,  229 => 80,  225 => 79,  219 => 75,  215 => 74,  211 => 73,  203 => 68,  199 => 67,  196 => 66,  193 => 65,  190 => 64,  187 => 63,  184 => 62,  181 => 61,  178 => 60,  175 => 59,  172 => 58,  169 => 57,  166 => 56,  163 => 55,  160 => 54,  157 => 53,  154 => 52,  152 => 51,  149 => 50,  146 => 49,  144 => 48,  140 => 46,  136 => 44,  130 => 42,  128 => 41,  123 => 39,  119 => 38,  116 => 37,  112 => 36,  95 => 21,  86 => 14,  84 => 13,  77 => 9,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}All Orders - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>All Orders</h1>
    <div class=\"header-actions\">
        <a href=\"{{ url('dashboard') }}\" class=\"btn btn-secondary\">Back to Dashboard</a>
    </div>
</div>

{% if orders is empty %}
    <div class=\"card text-center\">
        <div class=\"empty-state\">
            <h2>No orders found</h2>
            <p>There are no orders in the system yet.</p>
        </div>
    </div>
{% else %}
    <div class=\"card\">
        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {% for order in orders %}
                    <tr>
                        <td><strong>{{ order.getOrderNumber()|e }}</strong></td>
                        <td>{{ order.customerName ?? 'Unknown'|e }}</td>
                        <td>
                            {% if order.driverName %}
                                {{ order.driverName|e }}
                            {% else %}
                                <span class=\"text-muted\">Unassigned</span>
                            {% endif %}
                        </td>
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
                                {{ order.getPickupAddress()|slice(0, 35)|e }}
                                {% if order.getPickupAddress()|length > 35 %}...{% endif %}
                            </div>
                        </td>
                        <td>
                            <div class=\"address-preview\">
                                {{ order.getDeliveryAddress()|slice(0, 35)|e }}
                                {% if order.getDeliveryAddress()|length > 35 %}...{% endif %}
                            </div>
                        </td>
                        <td>
                            {{ order.getCreatedAt()|format_datetime('M d, Y g:i A') }}
                        </td>
                        <td>
                            <a href=\"{{ url('dispatcher/orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-secondary btn-sm\">View</a>
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    </div>
{% endif %}
{% endblock %}

{% block stylesheets %}
<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
}

.empty-state h2 {
    color: #6c757d;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6c757d;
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
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.text-muted {
    color: #6c757d;
    font-style: italic;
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

@media (max-width: 1024px) {
    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-preview {
        max-width: 150px;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>
{% endblock %}
", "dispatcher/orders/list.twig", "C:\\wamp64\\www\\dms\\src\\Views\\dispatcher\\orders\\list.twig");
    }
}
