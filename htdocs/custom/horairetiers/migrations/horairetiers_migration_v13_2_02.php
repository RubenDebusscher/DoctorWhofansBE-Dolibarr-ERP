<?php

dol_include_once('/h2g2/class/abstractmigration.class.php');

/**
 * Class ModuleHoraireTiersMigrationV13_2_02 Class to manage migration for version 13.2.02
 */
class HoraireTiersMigrationV13_2_02 extends AbstractMigration
{
	public $version = "13.2.02"; // Version of execution
	public $description = 'Migration for the version 13.2.02 of HoraireTiers module'; // Description
	public $name = 'HoraireTiersMigration_13.2.02'; // Migration name

	/**
	 * Method executed when we up the migration
	 *
	 * @return 	void
	 */
	public function up()
	{
		// empty migration
	}

	/**
	 * Method executed when we rollback the migration
	 *
	 * @return 	void
	 */
	public function down()
	{
		// empty migration
	}
}
