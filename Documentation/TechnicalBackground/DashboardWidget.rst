.. include:: /Includes.rst.txt

.. _dashboard-widget:

================
Dashboard Widget
================

The "tea" extension comes with a widget for the TYPO3 backend dashboard. It
lists the titles of all teas from all pages. It serves to illustrate how a
widget can be registered purely via configuration, using the widget types
shipped with TYPO3.

The widget is the core :php:`\TYPO3\CMS\Dashboard\Widgets\ListWidget`. It gets
its items from :php:`\TTN\Tea\Dashboard\Provider\TeaListDataProvider`, which
implements :php:`\TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface`.
No custom widget class and no custom template are needed.

Registration in the Services files
==================================

The general service configuration is in :file:`Configuration/Services.yaml`.
The widget is registered in :file:`Configuration/Services.php` as it
needs a conditional registration, which YAML cannot express. It uses the
:yaml:`dashboard.widget` service tag. The tag defines the identifier, the
widget group, the title, the description, the icon and the size.

EXT:dashboard is only suggested by this extension. Therefore, the registration
is wrapped in a :php:`class_exists()` check, and the :file:`Classes/Dashboard/`
directory is excluded from the automatic service loading in the
:file:`Services.yaml`. Without EXT:dashboard,
the extension works as before and the widget is simply not available.

Widget group
============

The widget is not listed under "General" in the widget wizard, but in its own
group "Tea". The group is registered in
:file:`Configuration/Backend/DashboardWidgetGroups.php` and referenced by the
:yaml:`groupNames` option of the :yaml:`dashboard.widget` tag.

.. seealso::

   For further details read the chapter about
   `dashboard widgets <https://docs.typo3.org/c/typo3/cms-dashboard/main/en-us/>`__
   in the dashboard manual.
