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

/* dispatcher/dashboard.twig */
class __TwigTemplate_e626b8bd56b64b88b1cedb80a4464b56 extends Template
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
        yield "Dispatcher Dashboard - ";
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
    <h1>Dispatcher Dashboard</h1>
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
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["completedTodayCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Completed Today</p>
        </div>
    </div>

    <div class=\"stat-card available\">
        <div class=\"stat-icon\">👥</div>
        <div class=\"stat-content\">
            <h3>";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["availableDriversCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Available Drivers</p>
        </div>
    </div>
</div>

<!-- Pending Orders Requiring Assignment -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Pending Orders Requiring Assignment</h2>
        <a href=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders/pending"), "html", null, true);
        yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    ";
        // line 52
        if (Twig\Extension\CoreExtension::testEmpty(($context["recentPending"] ?? null))) {
            // line 53
            yield "        <div class=\"empty-state\">
            <p>No pending orders at the moment.</p>
        </div>
    ";
        } else {
            // line 57
            yield "        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Pickup</th>
                    <th>Pickup Time</th>
                    <th>Delivery</th>
                    <th>Delivery Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 70
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentPending"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 71
                yield "                    <tr>
                        <td><strong>";
                // line 72
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 72));
                yield "</strong></td>
                        <td>";
                // line 73
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", true, true, false, 73) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 73)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 73), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unknown")));
                yield "</td>
                        <td>
                            <div class=\"address-preview\">
                                ";
                // line 76
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 76), 0, 30));
                yield "
                                ";
                // line 77
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 77)) > 30)) {
                    yield "...";
                }
                // line 78
                yield "                            </div>
                        </td>
                        <td>
                            ";
                // line 81
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 81)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 82
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 82), "M d, g:i A"), "html", null, true);
                    yield "
                            ";
                } else {
                    // line 84
                    yield "                                <span style=\"color: #999;\">Not scheduled</span>
                            ";
                }
                // line 86
                yield "                        </td>
                        <td>
                            <div class=\"address-preview\">
                                ";
                // line 89
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 89), 0, 30));
                yield "
                                ";
                // line 90
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 90)) > 30)) {
                    yield "...";
                }
                // line 91
                yield "                            </div>
                        </td>
                        <td>
                            ";
                // line 94
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 94)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 95
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 95), "M d, g:i A"), "html", null, true);
                    yield "
                            ";
                } else {
                    // line 97
                    yield "                                <span style=\"color: #999;\">Not scheduled</span>
                            ";
                }
                // line 99
                yield "                        </td>
                        <td>
                            <a href=\"";
                // line 101
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 101))), "html", null, true);
                yield "\" class=\"btn btn-primary btn-sm\">Assign</a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 105
            yield "            </tbody>
        </table>
    ";
        }
        // line 108
        yield "</div>

<!-- Active Deliveries -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Active Deliveries</h2>
        <a href=\"";
        // line 114
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
        yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    ";
        // line 117
        if (Twig\Extension\CoreExtension::testEmpty(($context["recentActive"] ?? null))) {
            // line 118
            yield "        <div class=\"empty-state\">
            <p>No active deliveries at the moment.</p>
        </div>
    ";
        } else {
            // line 122
            yield "        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Pickup → Delivery</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 133
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentActive"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 134
                yield "                    <tr>
                        <td><strong>";
                // line 135
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 135));
                yield "</strong></td>
                        <td>";
                // line 136
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", true, true, false, 136) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", false, false, false, 136)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", false, false, false, 136), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unassigned")));
                yield "</td>
                        <td>
                            ";
                // line 138
                $context["statusClass"] = "badge-secondary";
                // line 139
                yield "                            ";
                $context["statusLabel"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 139));
                // line 140
                yield "
                            ";
                // line 141
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 141) == "assigned")) {
                    // line 142
                    yield "                                ";
                    $context["statusClass"] = "badge-info";
                    // line 143
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 143) == "picked_up")) {
                    // line 144
                    yield "                                ";
                    $context["statusClass"] = "badge-primary";
                    // line 145
                    yield "                                ";
                    $context["statusLabel"] = "Picked Up";
                    // line 146
                    yield "                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 146) == "in_transit")) {
                    // line 147
                    yield "                                ";
                    $context["statusClass"] = "badge-warning";
                    // line 148
                    yield "                                ";
                    $context["statusLabel"] = "In Transit";
                    // line 149
                    yield "                            ";
                }
                // line 150
                yield "
                            <span class=\"badge ";
                // line 151
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                ";
                // line 152
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusLabel"] ?? null), "html", null, true);
                yield "
                            </span>
                        </td>
                        <td>
                            <div class=\"route-preview\">
                                ";
                // line 157
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 157), 0, 20));
                yield "...
                                →
                                ";
                // line 159
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 159), 0, 20));
                yield "...
                            </div>
                        </td>
                        <td>
                            <a href=\"";
                // line 163
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 163))), "html", null, true);
                yield "\" class=\"btn btn-secondary btn-sm\">View</a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 167
            yield "            </tbody>
        </table>
    ";
        }
        // line 170
        yield "</div>

<!-- Available Drivers -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Available Drivers</h2>
        <a href=\"";
        // line 176
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers"), "html", null, true);
        yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    ";
        // line 179
        if (Twig\Extension\CoreExtension::testEmpty(($context["availableDrivers"] ?? null))) {
            // line 180
            yield "        <div class=\"empty-state\">
            <p>No available drivers at the moment.</p>
        </div>
    ";
        } else {
            // line 184
            yield "        <div class=\"drivers-grid\">
            ";
            // line 185
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ($context["availableDrivers"] ?? null), 0, 6));
            foreach ($context['_seq'] as $context["_key"] => $context["driver"]) {
                // line 186
                yield "                <div class=\"driver-card\">
                    <div class=\"driver-info\">
                        <strong>";
                // line 188
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getFullName", [], "method", false, false, false, 188));
                yield "</strong>
                        <p>";
                // line 189
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehicleType", [], "method", false, false, false, 189)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehicleType", [], "method", false, false, false, 189), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unknown")));
                yield " - ";
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehiclePlate", [], "method", false, false, false, 189)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehiclePlate", [], "method", false, false, false, 189), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("")));
                yield "</p>
                        <div class=\"driver-stats\">
                            <span>📦 ";
                // line 191
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getTotalDeliveries", [], "method", false, false, false, 191), "html", null, true);
                yield " deliveries</span>
                        </div>
                    </div>
                    <span class=\"badge badge-success\">Available</span>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['driver'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 197
            yield "        </div>
    ";
        }
        // line 199
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "dispatcher/dashboard.twig";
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
        return array (  435 => 199,  431 => 197,  419 => 191,  412 => 189,  408 => 188,  404 => 186,  400 => 185,  397 => 184,  391 => 180,  389 => 179,  383 => 176,  375 => 170,  370 => 167,  360 => 163,  353 => 159,  348 => 157,  340 => 152,  336 => 151,  333 => 150,  330 => 149,  327 => 148,  324 => 147,  321 => 146,  318 => 145,  315 => 144,  312 => 143,  309 => 142,  307 => 141,  304 => 140,  301 => 139,  299 => 138,  294 => 136,  290 => 135,  287 => 134,  283 => 133,  270 => 122,  264 => 118,  262 => 117,  256 => 114,  248 => 108,  243 => 105,  233 => 101,  229 => 99,  225 => 97,  219 => 95,  217 => 94,  212 => 91,  208 => 90,  204 => 89,  199 => 86,  195 => 84,  189 => 82,  187 => 81,  182 => 78,  178 => 77,  174 => 76,  168 => 73,  164 => 72,  161 => 71,  157 => 70,  142 => 57,  136 => 53,  134 => 52,  128 => 49,  115 => 39,  104 => 31,  93 => 23,  82 => 15,  71 => 6,  64 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Dispatcher Dashboard - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Dispatcher Dashboard</h1>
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
            <h3>{{ completedTodayCount }}</h3>
            <p>Completed Today</p>
        </div>
    </div>

    <div class=\"stat-card available\">
        <div class=\"stat-icon\">👥</div>
        <div class=\"stat-content\">
            <h3>{{ availableDriversCount }}</h3>
            <p>Available Drivers</p>
        </div>
    </div>
</div>

<!-- Pending Orders Requiring Assignment -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Pending Orders Requiring Assignment</h2>
        <a href=\"{{ url('dispatcher/orders/pending') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    {% if recentPending is empty %}
        <div class=\"empty-state\">
            <p>No pending orders at the moment.</p>
        </div>
    {% else %}
        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Pickup</th>
                    <th>Pickup Time</th>
                    <th>Delivery</th>
                    <th>Delivery Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {% for order in recentPending %}
                    <tr>
                        <td><strong>{{ order.getOrderNumber()|e }}</strong></td>
                        <td>{{ order.customerName ?? 'Unknown'|e }}</td>
                        <td>
                            <div class=\"address-preview\">
                                {{ order.getPickupAddress()|slice(0, 30)|e }}
                                {% if order.getPickupAddress()|length > 30 %}...{% endif %}
                            </div>
                        </td>
                        <td>
                            {% if order.getScheduledPickupTime() %}
                                {{ order.getScheduledPickupTime()|format_datetime('M d, g:i A') }}
                            {% else %}
                                <span style=\"color: #999;\">Not scheduled</span>
                            {% endif %}
                        </td>
                        <td>
                            <div class=\"address-preview\">
                                {{ order.getDeliveryAddress()|slice(0, 30)|e }}
                                {% if order.getDeliveryAddress()|length > 30 %}...{% endif %}
                            </div>
                        </td>
                        <td>
                            {% if order.getScheduledDeliveryTime() %}
                                {{ order.getScheduledDeliveryTime()|format_datetime('M d, g:i A') }}
                            {% else %}
                                <span style=\"color: #999;\">Not scheduled</span>
                            {% endif %}
                        </td>
                        <td>
                            <a href=\"{{ url('dispatcher/orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-primary btn-sm\">Assign</a>
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    {% endif %}
</div>

<!-- Active Deliveries -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Active Deliveries</h2>
        <a href=\"{{ url('dispatcher/orders') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    {% if recentActive is empty %}
        <div class=\"empty-state\">
            <p>No active deliveries at the moment.</p>
        </div>
    {% else %}
        <table class=\"orders-table\">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Pickup → Delivery</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {% for order in recentActive %}
                    <tr>
                        <td><strong>{{ order.getOrderNumber()|e }}</strong></td>
                        <td>{{ order.driverName ?? 'Unassigned'|e }}</td>
                        <td>
                            {% set statusClass = 'badge-secondary' %}
                            {% set statusLabel = order.getStatus()|capitalize %}

                            {% if order.getStatus() == 'assigned' %}
                                {% set statusClass = 'badge-info' %}
                            {% elseif order.getStatus() == 'picked_up' %}
                                {% set statusClass = 'badge-primary' %}
                                {% set statusLabel = 'Picked Up' %}
                            {% elseif order.getStatus() == 'in_transit' %}
                                {% set statusClass = 'badge-warning' %}
                                {% set statusLabel = 'In Transit' %}
                            {% endif %}

                            <span class=\"badge {{ statusClass }}\">
                                {{ statusLabel }}
                            </span>
                        </td>
                        <td>
                            <div class=\"route-preview\">
                                {{ order.getPickupAddress()|slice(0, 20)|e }}...
                                →
                                {{ order.getDeliveryAddress()|slice(0, 20)|e }}...
                            </div>
                        </td>
                        <td>
                            <a href=\"{{ url('dispatcher/orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-secondary btn-sm\">View</a>
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    {% endif %}
</div>

<!-- Available Drivers -->
<div class=\"card\">
    <div class=\"card-header-section\">
        <h2>Available Drivers</h2>
        <a href=\"{{ url('dispatcher/drivers') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    {% if availableDrivers is empty %}
        <div class=\"empty-state\">
            <p>No available drivers at the moment.</p>
        </div>
    {% else %}
        <div class=\"drivers-grid\">
            {% for driver in availableDrivers|slice(0, 6) %}
                <div class=\"driver-card\">
                    <div class=\"driver-info\">
                        <strong>{{ driver.getFullName()|e }}</strong>
                        <p>{{ driver.getVehicleType() ?: 'Unknown'|e }} - {{ driver.getVehiclePlate() ?: ''|e }}</p>
                        <div class=\"driver-stats\">
                            <span>📦 {{ driver.getTotalDeliveries() }} deliveries</span>
                        </div>
                    </div>
                    <span class=\"badge badge-success\">Available</span>
                </div>
            {% endfor %}
        </div>
    {% endif %}
</div>
{% endblock %}
", "dispatcher/dashboard.twig", "C:\\wamp64\\www\\dms\\src\\Views\\dispatcher\\dashboard.twig");
    }
}
