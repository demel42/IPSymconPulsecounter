<?php

declare(strict_types=1);

trait PulsecounterLocalLib
{
    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    public static $PULSECOUNTER_UNDEF = -1;
    public static $PULSECOUNTER_ELECTRICITY = 0;
    public static $PULSECOUNTER_GAS = 1;
    public static $PULSECOUNTER_WATER = 2;

    // Definition der Variablenprofile des Moduls (auch Grundlage der Darstellungen)
    private function ModuleVarProfile(string $ident): false|array
    {
        switch ($ident) {
            case 'Pulsecounter.Wifi':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' dBm',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Intensity',
                    'associations' => [],
                ];
                break;
            case 'Pulsecounter.sec':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Clock',
                    'associations' => [],
                ];
                break;
            case 'Pulsecounter.kWh':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kWh',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Pulsecounter.kW':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kW',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Pulsecounter.m3_h':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' m3/h',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Pulsecounter.m3':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' m3',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames(): array
    {
        return [
            'Pulsecounter.Wifi',
            'Pulsecounter.sec',
            'Pulsecounter.kWh',
            'Pulsecounter.kW',
            'Pulsecounter.m3_h',
            'Pulsecounter.m3',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false): void
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }
}
