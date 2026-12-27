# Cache
By default, data fetched from providers with a `GET` request is cached for performance for 1 hour. You can control this via the `enableCache` and `cacheDuration` plugin settings. Requests using any other method, such as `POST`, are never cached and go to the provider every time. Empty results are cached too, so new items can take up to an hour to show on a page that had none.

You may wish to disable Consume's automatic caching to use your own `{% cache %}` Twig tag to control caching at the template level.

```
{% cache using key 'my-data' for 1 day %}
    {% set data = craft.consume.fetchData('myClient') %}

    {% for item in data %}
        {# ... #}
    {% endfor %}
{% endcache %}
```