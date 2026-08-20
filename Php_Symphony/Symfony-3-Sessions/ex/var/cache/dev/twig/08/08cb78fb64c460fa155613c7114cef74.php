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

/* posts/tablePosts.html.twig */
class __TwigTemplate_0f955a46e5a04c00eded9dc45dc1740a extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "posts/tablePosts.html.twig"));

        // line 1
        yield "<div class=\"posts-cards\">
";
        // line 2
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["posts"]) || array_key_exists("posts", $context) ? $context["posts"] : (function () { throw new RuntimeError('Variable "posts" does not exist.', 2, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["post"]) {
            // line 3
            yield "    <div class=\"post-card\">
    ";
            // line 4
            if ((($tmp = (isset($context["id_connected_user"]) || array_key_exists("id_connected_user", $context) ? $context["id_connected_user"] : (function () { throw new RuntimeError('Variable "id_connected_user" does not exist.', 4, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 5
                yield "        <h3>
            <a href=\"";
                // line 6
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_post_details", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["post"], "id", [], "any", false, false, false, 6)]), "html", null, true);
                yield "\" class=\"post-link\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "title", [], "any", false, false, false, 6), "html", null, true);
                yield "</a>
        </h3>
    ";
            } else {
                // line 9
                yield "        <h3>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "title", [], "any", false, false, false, 9), "html", null, true);
                yield "</h3>
    ";
            }
            // line 11
            yield "        <div class=\"post-footer\">
            <p class=\"post-like\">Likes: ";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "getLikeCount", [], "method", false, false, false, 12), "html", null, true);
            yield "</p>
            <p class=\"post-dislike\">Dislikes: ";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "getDislikeCount", [], "method", false, false, false, 13), "html", null, true);
            yield "</p>
                <p class=\"post-author\">";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "author", [], "any", false, false, false, 14), "username", [], "any", false, false, false, 14), "html", null, true);
            yield " Reputation: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "author", [], "any", false, false, false, 14), "getReputation", [], "method", false, false, false, 14), "html", null, true);
            yield "</p>
                <p class=\"post-date\">";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "created", [], "any", false, false, false, 15), "Y-m-d H:i"), "html", null, true);
            yield "</p>
        </div>
    </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['post'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 19
        yield "</div>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "posts/tablePosts.html.twig";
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
        return array (  101 => 19,  91 => 15,  85 => 14,  81 => 13,  77 => 12,  74 => 11,  68 => 9,  60 => 6,  57 => 5,  55 => 4,  52 => 3,  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"posts-cards\">
{% for post in posts %}
    <div class=\"post-card\">
    {% if id_connected_user %}
        <h3>
            <a href=\"{{ path('app_post_details', {'id': post.id}) }}\" class=\"post-link\">{{ post.title }}</a>
        </h3>
    {% else %}
        <h3>{{ post.title }}</h3>
    {% endif %}
        <div class=\"post-footer\">
            <p class=\"post-like\">Likes: {{ post.getLikeCount() }}</p>
            <p class=\"post-dislike\">Dislikes: {{ post.getDislikeCount() }}</p>
                <p class=\"post-author\">{{ post.author.username }} Reputation: {{ post.author.getReputation() }}</p>
                <p class=\"post-date\">{{ post.created|date('Y-m-d H:i') }}</p>
        </div>
    </div>
{% endfor %}
</div>", "posts/tablePosts.html.twig", "/media/sf_dossier_partage/symfony-session/ex/templates/posts/tablePosts.html.twig");
    }
}
