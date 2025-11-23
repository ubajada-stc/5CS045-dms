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

/* dispatcher/orders/pending.twig */
class __TwigTemplate_c331d3b4bfc302e64a3579e68bc08034 extends Template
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
        yield "Pending Orders - ";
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
    <h1>Pending Orders</h1>
    <div class=\"header-actions\">
        <a href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">All Orders</a>
        <a href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dashboard"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Back to Dashboard</a>
    </div>
</div>

";
        // line 14
        if (Twig\Extension\CoreExtension::testEmpty(($context["orders"] ?? null))) {
            // line 15
            yield "    <div class=\"card text-center\">
        <div class=\"empty-state\">
            <h2>No pending orders</h2>
            <p>All orders have been assigned to drivers.</p>
            <a href=\"";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
            yield "\" class=\"btn btn-primary mt-2\">View All Orders</a>
        </div>
    </div>
";
        } else {
            // line 23
            yield "    <div class=\"card\">
        <div class=\"alert alert-info\">
            <strong>";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["orders"] ?? null)), "html", null, true);
            yield "</strong> order(s) awaiting driver assignment.
        </div>

        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Pickup Address</th>
                    <th>Pickup Time</th>
                    <th>Delivery Address</th>
                    <th>Delivery Time</th>
                    <th>Package</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 43
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["orders"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 44
                yield "                    <tr>
                        <td><strong>";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 45));
                yield "</strong></td>
                        <td>";
                // line 46
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", true, true, false, 46) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 46)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 46), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unknown")));
                yield "</td>
                        <td>
                            <div class=\"address-info\">
                                <div class=\"address-preview\">
                                    ";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 50));
                yield "
                                </div>
                                ";
                // line 52
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupContactName", [], "method", false, false, false, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 53
                    yield "                                    <small class=\"contact-info\">
                                        ";
                    // line 54
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupContactName", [], "method", false, false, false, 54));
                    yield "
                                        ";
                    // line 55
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupContactPhone", [], "method", false, false, false, 55)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 56
                        yield "                                            - ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupContactPhone", [], "method", false, false, false, 56));
                        yield "
                                        ";
                    }
                    // line 58
                    yield "                                    </small>
                                ";
                }
                // line 60
                yield "                            </div>
                        </td>
                        <td>
                            ";
                // line 63
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 63)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 64
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_date')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 64), "M d, Y"), "html", null, true);
                    yield "
                                <br><small>";
                    // line 65
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 65), "g:i A"), "html", null, true);
                    yield "</small>
                            ";
                } else {
                    // line 67
                    yield "                                <span style=\"color: #999;\">Not scheduled</span>
                            ";
                }
                // line 69
                yield "                        </td>
                        <td>
                            <div class=\"address-info\">
                                <div class=\"address-preview\">
                                    ";
                // line 73
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 73));
                yield "
                                </div>
                                <small class=\"contact-info\">
                                    ";
                // line 76
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryContactName", [], "method", false, false, false, 76));
                yield "
                                    - ";
                // line 77
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryContactPhone", [], "method", false, false, false, 77));
                yield "
                                </small>
                            </div>
                        </td>
                        <td>
                            ";
                // line 82
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 82)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 83
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_date')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 83), "M d, Y"), "html", null, true);
                    yield "
                                <br><small>";
                    // line 84
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 84), "g:i A"), "html", null, true);
                    yield "</small>
                            ";
                } else {
                    // line 86
                    yield "                                <span style=\"color: #999;\">Not scheduled</span>
                            ";
                }
                // line 88
                yield "                        </td>
                        <td>
                            ";
                // line 90
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPackageDescription", [], "method", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 91
                    yield "                                <div class=\"package-info\">
                                    ";
                    // line 92
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPackageDescription", [], "method", false, false, false, 92), 0, 30));
                    yield "
                                    ";
                    // line 93
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPackageDescription", [], "method", false, false, false, 93)) > 30)) {
                        yield "...";
                    }
                    // line 94
                    yield "                                </div>
                            ";
                }
                // line 96
                yield "                            ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPackageWeight", [], "method", false, false, false, 96)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 97
                    yield "                                <small>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPackageWeight", [], "method", false, false, false, 97), "html", null, true);
                    yield " kg</small>
                            ";
                }
                // line 99
                yield "                        </td>
                        <td>
                            ";
                // line 101
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_date')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getCreatedAt", [], "method", false, false, false, 101), "M d, Y"), "html", null, true);
                yield "
                            <br><small>";
                // line 102
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getCreatedAt", [], "method", false, false, false, 102), "g:i A"), "html", null, true);
                yield "</small>
                        </td>
                        <td>
                            <a href=\"";
                // line 105
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 105))), "html", null, true);
                yield "\" class=\"btn btn-sm btn-primary\">
                                Assign Driver
                            </a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 111
            yield "            </tbody>
        </table>
    </div>
";
        }
        yield from [];
    }

    // line 117
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 118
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

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 4px;
    border-left: 4px solid;
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #17a2b8;
    color: #0c5460;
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
    margin-bottom: 20px;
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
    vertical-align: top;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.address-info {
    max-width: 300px;
}

.address-preview {
    font-size: 14px;
    margin-bottom: 5px;
    line-height: 1.4;
}

.contact-info {
    display: block;
    color: #6c757d;
    font-size: 12px;
}

.package-info {
    font-size: 13px;
    margin-bottom: 3px;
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

@media (max-width: 1024px) {
    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-info {
        max-width: 200px;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .header-actions {
        flex-direction: column;
        width: 100%;
    }

    .header-actions .btn {
        width: 100%;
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
        return "dispatcher/orders/pending.twig";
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
        return array (  305 => 118,  298 => 117,  289 => 111,  277 => 105,  271 => 102,  267 => 101,  263 => 99,  257 => 97,  254 => 96,  250 => 94,  246 => 93,  242 => 92,  239 => 91,  237 => 90,  233 => 88,  229 => 86,  224 => 84,  219 => 83,  217 => 82,  209 => 77,  205 => 76,  199 => 73,  193 => 69,  189 => 67,  184 => 65,  179 => 64,  177 => 63,  172 => 60,  168 => 58,  162 => 56,  160 => 55,  156 => 54,  153 => 53,  151 => 52,  146 => 50,  139 => 46,  135 => 45,  132 => 44,  128 => 43,  107 => 25,  103 => 23,  96 => 19,  90 => 15,  88 => 14,  81 => 10,  77 => 9,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Pending Orders - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Pending Orders</h1>
    <div class=\"header-actions\">
        <a href=\"{{ url('dispatcher/orders') }}\" class=\"btn btn-secondary\">All Orders</a>
        <a href=\"{{ url('dashboard') }}\" class=\"btn btn-secondary\">Back to Dashboard</a>
    </div>
</div>

{% if orders is empty %}
    <div class=\"card text-center\">
        <div class=\"empty-state\">
            <h2>No pending orders</h2>
            <p>All orders have been assigned to drivers.</p>
            <a href=\"{{ url('dispatcher/orders') }}\" class=\"btn btn-primary mt-2\">View All Orders</a>
        </div>
    </div>
{% else %}
    <div class=\"card\">
        <div class=\"alert alert-info\">
            <strong>{{ orders|length }}</strong> order(s) awaiting driver assignment.
        </div>

        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Pickup Address</th>
                    <th>Pickup Time</th>
                    <th>Delivery Address</th>
                    <th>Delivery Time</th>
                    <th>Package</th>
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
                            <div class=\"address-info\">
                                <div class=\"address-preview\">
                                    {{ order.getPickupAddress()|e }}
                                </div>
                                {% if order.getPickupContactName() %}
                                    <small class=\"contact-info\">
                                        {{ order.getPickupContactName()|e }}
                                        {% if order.getPickupContactPhone() %}
                                            - {{ order.getPickupContactPhone()|e }}
                                        {% endif %}
                                    </small>
                                {% endif %}
                            </div>
                        </td>
                        <td>
                            {% if order.getScheduledPickupTime() %}
                                {{ order.getScheduledPickupTime()|format_date('M d, Y') }}
                                <br><small>{{ order.getScheduledPickupTime()|format_datetime('g:i A') }}</small>
                            {% else %}
                                <span style=\"color: #999;\">Not scheduled</span>
                            {% endif %}
                        </td>
                        <td>
                            <div class=\"address-info\">
                                <div class=\"address-preview\">
                                    {{ order.getDeliveryAddress()|e }}
                                </div>
                                <small class=\"contact-info\">
                                    {{ order.getDeliveryContactName()|e }}
                                    - {{ order.getDeliveryContactPhone()|e }}
                                </small>
                            </div>
                        </td>
                        <td>
                            {% if order.getScheduledDeliveryTime() %}
                                {{ order.getScheduledDeliveryTime()|format_date('M d, Y') }}
                                <br><small>{{ order.getScheduledDeliveryTime()|format_datetime('g:i A') }}</small>
                            {% else %}
                                <span style=\"color: #999;\">Not scheduled</span>
                            {% endif %}
                        </td>
                        <td>
                            {% if order.getPackageDescription() %}
                                <div class=\"package-info\">
                                    {{ order.getPackageDescription()|slice(0, 30)|e }}
                                    {% if order.getPackageDescription()|length > 30 %}...{% endif %}
                                </div>
                            {% endif %}
                            {% if order.getPackageWeight() %}
                                <small>{{ order.getPackageWeight() }} kg</small>
                            {% endif %}
                        </td>
                        <td>
                            {{ order.getCreatedAt()|format_date('M d, Y') }}
                            <br><small>{{ order.getCreatedAt()|format_datetime('g:i A') }}</small>
                        </td>
                        <td>
                            <a href=\"{{ url('dispatcher/orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-sm btn-primary\">
                                Assign Driver
                            </a>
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

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 4px;
    border-left: 4px solid;
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #17a2b8;
    color: #0c5460;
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
    margin-bottom: 20px;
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
    vertical-align: top;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.address-info {
    max-width: 300px;
}

.address-preview {
    font-size: 14px;
    margin-bottom: 5px;
    line-height: 1.4;
}

.contact-info {
    display: block;
    color: #6c757d;
    font-size: 12px;
}

.package-info {
    font-size: 13px;
    margin-bottom: 3px;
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

@media (max-width: 1024px) {
    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-info {
        max-width: 200px;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .header-actions {
        flex-direction: column;
        width: 100%;
    }

    .header-actions .btn {
        width: 100%;
    }
}
</style>
{% endblock %}
", "dispatcher/orders/pending.twig", "C:\\wamp64\\www\\dms\\src\\Views\\dispatcher\\orders\\pending.twig");
    }
}
