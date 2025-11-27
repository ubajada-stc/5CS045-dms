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
    <div class=\"stat-card border-l-4 border-warning-500\">
        <div class=\"stat-icon\">⏳</div>
        <div class=\"stat-content\">
            <h3>";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["pendingCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Pending Orders</p>
        </div>
    </div>

    <div class=\"stat-card border-l-4 border-primary-500\">
        <div class=\"stat-icon\">🚚</div>
        <div class=\"stat-content\">
            <h3>";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["activeCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Active Deliveries</p>
        </div>
    </div>

    <div class=\"stat-card border-l-4 border-success-500\">
        <div class=\"stat-icon\">✓</div>
        <div class=\"stat-content\">
            <h3>";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["completedTodayCount"] ?? null), "html", null, true);
        yield "</h3>
            <p>Completed Today</p>
        </div>
    </div>

    <div class=\"stat-card border-l-4 border-info-500\">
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
    <div class=\"flex justify-between items-center mb-6\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0\">Pending Orders Requiring Assignment</h2>
        <a href=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders/pending"), "html", null, true);
        yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    ";
        // line 52
        if (Twig\Extension\CoreExtension::testEmpty(($context["recentPending"] ?? null))) {
            // line 53
            yield "        <div class=\"text-center py-8 text-gray-500\">
            <p class=\"m-0\">No pending orders at the moment.</p>
        </div>
    ";
        } else {
            // line 57
            yield "        <div class=\"overflow-x-auto\">
            <table class=\"table\">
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
            // line 71
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentPending"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 72
                yield "                        <tr>
                            <td><strong>";
                // line 73
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 73));
                yield "</strong></td>
                            <td>";
                // line 74
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", true, true, false, 74) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 74)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "customerName", [], "any", false, false, false, 74), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unknown")));
                yield "</td>
                            <td>
                                <div class=\"text-sm text-gray-600\">
                                    ";
                // line 77
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 77), 0, 30));
                yield "
                                    ";
                // line 78
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 78)) > 30)) {
                    yield "...";
                }
                // line 79
                yield "                                </div>
                            </td>
                            <td>
                                ";
                // line 82
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 82)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 83
                    yield "                                    ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledPickupTime", [], "method", false, false, false, 83), "M d, g:i A"), "html", null, true);
                    yield "
                                ";
                } else {
                    // line 85
                    yield "                                    <span class=\"text-gray-400\">Not scheduled</span>
                                ";
                }
                // line 87
                yield "                            </td>
                            <td>
                                <div class=\"text-sm text-gray-600\">
                                    ";
                // line 90
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 90), 0, 30));
                yield "
                                    ";
                // line 91
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 91)) > 30)) {
                    yield "...";
                }
                // line 92
                yield "                                </div>
                            </td>
                            <td>
                                ";
                // line 95
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 95)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 96
                    yield "                                    ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getScheduledDeliveryTime", [], "method", false, false, false, 96), "M d, g:i A"), "html", null, true);
                    yield "
                                ";
                } else {
                    // line 98
                    yield "                                    <span class=\"text-gray-400\">Not scheduled</span>
                                ";
                }
                // line 100
                yield "                            </td>
                            <td>
                                <a href=\"";
                // line 102
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 102))), "html", null, true);
                yield "\" class=\"btn btn-primary btn-sm\">Assign</a>
                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 106
            yield "                </tbody>
            </table>
        </div>
    ";
        }
        // line 110
        yield "</div>

<!-- Active Deliveries -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-6\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0\">Active Deliveries</h2>
        <a href=\"";
        // line 116
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/orders"), "html", null, true);
        yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    ";
        // line 119
        if (Twig\Extension\CoreExtension::testEmpty(($context["recentActive"] ?? null))) {
            // line 120
            yield "        <div class=\"text-center py-8 text-gray-500\">
            <p class=\"m-0\">No active deliveries at the moment.</p>
        </div>
    ";
        } else {
            // line 124
            yield "        <div class=\"overflow-x-auto\">
            <table class=\"table\">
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
            // line 136
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentActive"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 137
                yield "                        <tr>
                            <td><strong>";
                // line 138
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getOrderNumber", [], "method", false, false, false, 138));
                yield "</strong></td>
                            <td>";
                // line 139
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", true, true, false, 139) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", false, false, false, 139)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "driverName", [], "any", false, false, false, 139), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unassigned")));
                yield "</td>
                            <td>
                                ";
                // line 141
                $context["statusClass"] = "badge-secondary";
                // line 142
                yield "                                ";
                $context["statusLabel"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 142));
                // line 143
                yield "
                                ";
                // line 144
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 144) == "assigned")) {
                    // line 145
                    yield "                                    ";
                    $context["statusClass"] = "badge-info";
                    // line 146
                    yield "                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 146) == "picked_up")) {
                    // line 147
                    yield "                                    ";
                    $context["statusClass"] = "badge-primary";
                    // line 148
                    yield "                                    ";
                    $context["statusLabel"] = "Picked Up";
                    // line 149
                    yield "                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getStatus", [], "method", false, false, false, 149) == "in_transit")) {
                    // line 150
                    yield "                                    ";
                    $context["statusClass"] = "badge-warning";
                    // line 151
                    yield "                                    ";
                    $context["statusLabel"] = "In Transit";
                    // line 152
                    yield "                                ";
                }
                // line 153
                yield "
                                <span class=\"badge ";
                // line 154
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                    ";
                // line 155
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusLabel"] ?? null), "html", null, true);
                yield "
                                </span>
                            </td>
                            <td>
                                <div class=\"text-sm text-gray-600\">
                                    ";
                // line 160
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getPickupAddress", [], "method", false, false, false, 160), 0, 20));
                yield "...
                                    →
                                    ";
                // line 162
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getDeliveryAddress", [], "method", false, false, false, 162), 0, 20));
                yield "...
                                </div>
                            </td>
                            <td>
                                <a href=\"";
                // line 166
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/orders/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["order"], "getGuid", [], "method", false, false, false, 166))), "html", null, true);
                yield "\" class=\"btn btn-secondary btn-sm\">View</a>
                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 170
            yield "                </tbody>
            </table>
        </div>
    ";
        }
        // line 174
        yield "</div>

<!-- Available Drivers -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-6\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0\">Available Drivers</h2>
        <a href=\"";
        // line 180
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers"), "html", null, true);
        yield "\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    ";
        // line 183
        if (Twig\Extension\CoreExtension::testEmpty(($context["availableDrivers"] ?? null))) {
            // line 184
            yield "        <div class=\"text-center py-8 text-gray-500\">
            <p class=\"m-0\">No available drivers at the moment.</p>
        </div>
    ";
        } else {
            // line 188
            yield "        <div class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4\">
            ";
            // line 189
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ($context["availableDrivers"] ?? null), 0, 6));
            foreach ($context['_seq'] as $context["_key"] => $context["driver"]) {
                // line 190
                yield "                <div class=\"bg-gray-50 rounded-lg p-4 border border-gray-200 hover:border-primary-300 transition-colors\">
                    <div class=\"flex justify-between items-start mb-2\">
                        <div class=\"flex-1\">
                            <strong class=\"text-gray-800 block mb-1\">";
                // line 193
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getFullName", [], "method", false, false, false, 193));
                yield "</strong>
                            <p class=\"text-sm text-gray-600 m-0\">";
                // line 194
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehicleType", [], "method", false, false, false, 194)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehicleType", [], "method", false, false, false, 194), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Unknown")));
                yield " - ";
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehiclePlate", [], "method", false, false, false, 194)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehiclePlate", [], "method", false, false, false, 194), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("")));
                yield "</p>
                        </div>
                        <span class=\"badge badge-success ml-2\">Available</span>
                    </div>
                    <div class=\"text-sm text-gray-500 mt-2\">
                        <span>📦 ";
                // line 199
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getTotalDeliveries", [], "method", false, false, false, 199), "html", null, true);
                yield " deliveries</span>
                    </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['driver'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 203
            yield "        </div>
    ";
        }
        // line 205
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
        return array (  441 => 205,  437 => 203,  427 => 199,  417 => 194,  413 => 193,  408 => 190,  404 => 189,  401 => 188,  395 => 184,  393 => 183,  387 => 180,  379 => 174,  373 => 170,  363 => 166,  356 => 162,  351 => 160,  343 => 155,  339 => 154,  336 => 153,  333 => 152,  330 => 151,  327 => 150,  324 => 149,  321 => 148,  318 => 147,  315 => 146,  312 => 145,  310 => 144,  307 => 143,  304 => 142,  302 => 141,  297 => 139,  293 => 138,  290 => 137,  286 => 136,  272 => 124,  266 => 120,  264 => 119,  258 => 116,  250 => 110,  244 => 106,  234 => 102,  230 => 100,  226 => 98,  220 => 96,  218 => 95,  213 => 92,  209 => 91,  205 => 90,  200 => 87,  196 => 85,  190 => 83,  188 => 82,  183 => 79,  179 => 78,  175 => 77,  169 => 74,  165 => 73,  162 => 72,  158 => 71,  142 => 57,  136 => 53,  134 => 52,  128 => 49,  115 => 39,  104 => 31,  93 => 23,  82 => 15,  71 => 6,  64 => 5,  52 => 3,  41 => 1,);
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
    <div class=\"stat-card border-l-4 border-warning-500\">
        <div class=\"stat-icon\">⏳</div>
        <div class=\"stat-content\">
            <h3>{{ pendingCount }}</h3>
            <p>Pending Orders</p>
        </div>
    </div>

    <div class=\"stat-card border-l-4 border-primary-500\">
        <div class=\"stat-icon\">🚚</div>
        <div class=\"stat-content\">
            <h3>{{ activeCount }}</h3>
            <p>Active Deliveries</p>
        </div>
    </div>

    <div class=\"stat-card border-l-4 border-success-500\">
        <div class=\"stat-icon\">✓</div>
        <div class=\"stat-content\">
            <h3>{{ completedTodayCount }}</h3>
            <p>Completed Today</p>
        </div>
    </div>

    <div class=\"stat-card border-l-4 border-info-500\">
        <div class=\"stat-icon\">👥</div>
        <div class=\"stat-content\">
            <h3>{{ availableDriversCount }}</h3>
            <p>Available Drivers</p>
        </div>
    </div>
</div>

<!-- Pending Orders Requiring Assignment -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-6\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0\">Pending Orders Requiring Assignment</h2>
        <a href=\"{{ url('dispatcher/orders/pending') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    {% if recentPending is empty %}
        <div class=\"text-center py-8 text-gray-500\">
            <p class=\"m-0\">No pending orders at the moment.</p>
        </div>
    {% else %}
        <div class=\"overflow-x-auto\">
            <table class=\"table\">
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
                                <div class=\"text-sm text-gray-600\">
                                    {{ order.getPickupAddress()|slice(0, 30)|e }}
                                    {% if order.getPickupAddress()|length > 30 %}...{% endif %}
                                </div>
                            </td>
                            <td>
                                {% if order.getScheduledPickupTime() %}
                                    {{ order.getScheduledPickupTime()|format_datetime('M d, g:i A') }}
                                {% else %}
                                    <span class=\"text-gray-400\">Not scheduled</span>
                                {% endif %}
                            </td>
                            <td>
                                <div class=\"text-sm text-gray-600\">
                                    {{ order.getDeliveryAddress()|slice(0, 30)|e }}
                                    {% if order.getDeliveryAddress()|length > 30 %}...{% endif %}
                                </div>
                            </td>
                            <td>
                                {% if order.getScheduledDeliveryTime() %}
                                    {{ order.getScheduledDeliveryTime()|format_datetime('M d, g:i A') }}
                                {% else %}
                                    <span class=\"text-gray-400\">Not scheduled</span>
                                {% endif %}
                            </td>
                            <td>
                                <a href=\"{{ url('dispatcher/orders/view/' ~ order.getGuid()) }}\" class=\"btn btn-primary btn-sm\">Assign</a>
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    {% endif %}
</div>

<!-- Active Deliveries -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-6\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0\">Active Deliveries</h2>
        <a href=\"{{ url('dispatcher/orders') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    {% if recentActive is empty %}
        <div class=\"text-center py-8 text-gray-500\">
            <p class=\"m-0\">No active deliveries at the moment.</p>
        </div>
    {% else %}
        <div class=\"overflow-x-auto\">
            <table class=\"table\">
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
                                <div class=\"text-sm text-gray-600\">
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
        </div>
    {% endif %}
</div>

<!-- Available Drivers -->
<div class=\"card\">
    <div class=\"flex justify-between items-center mb-6\">
        <h2 class=\"text-xl font-semibold text-gray-800 m-0\">Available Drivers</h2>
        <a href=\"{{ url('dispatcher/drivers') }}\" class=\"btn btn-secondary btn-sm\">View All</a>
    </div>

    {% if availableDrivers is empty %}
        <div class=\"text-center py-8 text-gray-500\">
            <p class=\"m-0\">No available drivers at the moment.</p>
        </div>
    {% else %}
        <div class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4\">
            {% for driver in availableDrivers|slice(0, 6) %}
                <div class=\"bg-gray-50 rounded-lg p-4 border border-gray-200 hover:border-primary-300 transition-colors\">
                    <div class=\"flex justify-between items-start mb-2\">
                        <div class=\"flex-1\">
                            <strong class=\"text-gray-800 block mb-1\">{{ driver.getFullName()|e }}</strong>
                            <p class=\"text-sm text-gray-600 m-0\">{{ driver.getVehicleType() ?: 'Unknown'|e }} - {{ driver.getVehiclePlate() ?: ''|e }}</p>
                        </div>
                        <span class=\"badge badge-success ml-2\">Available</span>
                    </div>
                    <div class=\"text-sm text-gray-500 mt-2\">
                        <span>📦 {{ driver.getTotalDeliveries() }} deliveries</span>
                    </div>
                </div>
            {% endfor %}
        </div>
    {% endif %}
</div>
{% endblock %}
", "dispatcher/dashboard.twig", "C:\\wamp64\\www\\dms\\src\\Views\\dispatcher\\dashboard.twig");
    }
}
